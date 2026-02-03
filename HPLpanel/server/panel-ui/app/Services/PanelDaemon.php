<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use RuntimeException;

class PanelDaemon
{
    // Path to the privileged daemon socket
    // In dev, this might be a TCP port or a different path
    protected string $socketPath = '/run/paneld.sock';

    /**
     * Send a command to the privileged daemon.
     *
     * @param string $action e.g., 'tenant.create'
     * @param array $params e.g., ['user' => 'alice', 'domain' => 'alice.com']
     * @return array Response data
     * @throws RuntimeException
     */
    public function execute(string $action, array $params = []): array
    {
        $payload = json_encode([
            'action' => $action,
            'params' => $params,
        ]);

        try {
            $response = $this->sendToSocket($payload);
        } catch (\Exception $e) {
            Log::critical("PanelDaemon connection failed: " . $e->getMessage(), [
                'action' => $action,
                'params' => $params
            ]);
            throw new RuntimeException("System daemon unavailable: " . $e->getMessage());
        }

        $result = json_decode($response, true);

        if (!isset($result['success']) || !$result['success']) {
            $msg = $result['message'] ?? 'Unknown error';
            Log::error("PanelDaemon action failed", ['action' => $action, 'error' => $msg]);
            throw new RuntimeException("System error: " . $msg);
        }

        return $result['data'] ?? [];
    }

    protected function sendToSocket(string $payload): string
    {
        $socket = stream_socket_client("unix://{$this->socketPath}", $errno, $errstr, 5);

        if (!$socket) {
            throw new \Exception("Socket error $errno: $errstr");
        }

        // Send request (HTTP over Socket or raw JSON? 
        // Our Go daemon uses net/http on the socket, so we need to send a valid HTTP request)
        
        $request  = "POST /api/v1/execute HTTP/1.1\r\n";
        $request .= "Host: localhost\r\n";
        $request .= "Content-Type: application/json\r\n";
        $request .= "Content-Length: " . strlen($payload) . "\r\n";
        $request .= "Connection: close\r\n\r\n";
        $request .= $payload;

        fwrite($socket, $request);

        // Read response
        $response = stream_get_contents($socket);
        fclose($socket);

        // Parse HTTP response (remove headers)
        list($headers, $body) = explode("\r\n\r\n", $response, 2);

        return $body;
    }
}
