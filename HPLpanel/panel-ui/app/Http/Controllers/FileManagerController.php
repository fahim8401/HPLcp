<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FileManagerController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index(Tenant $tenant, Request $request)
    {
        $path = $request->get('path', '/');
        
        try {
            $files = $this->daemon->execute('file.list', [
                'user' => $tenant->username,
                'path' => $path
            ]);
            return view('tenants.files', compact('tenant', 'files', 'path'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function globalIndex(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            $tenant = Tenant::where('user_id', Auth::id())->first();
            if ($tenant) {
                return redirect()->route('files.index', $tenant);
            }
            return redirect()->route('tenants.index')->with('error', 'Please create a website to access File Manager.');
        }

        // Use 'admin' user for system file browsing
        $user = 'admin'; 
        $path = $request->get('path', '/');
        
        try {
            $files = $this->daemon->execute('file.list', [
                'user' => $user,
                'path' => $path
            ]);
            
            // Create a dummy tenant for the view
            $tenant = new Tenant();
            $tenant->forceFill([
                'id' => 0,
                'username' => 'admin',
                'domain' => 'System Root',
            ]);
            
            return view('tenants.files', compact('tenant', 'files', 'path'));
        } catch (\Exception $e) {
             return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        try {
            $data = $this->daemon->execute('file.read', [
                'user' => $tenant->username,
                'path' => $path
            ]);
            return view('tenants.file_editor', [
                'tenant' => $tenant,
                'path' => $path,
                'content' => $data['content']
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        $content = $request->get('content');

        try {
            $this->daemon->execute('file.write', [
                'user' => $tenant->username,
                'path' => $path,
                'content' => $content
            ]);
            return back()->with('success', 'File saved successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function createDirectory(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        $name = $request->get('name');
        
        try {
            $this->daemon->execute('file.mkdir', [
                'user' => $tenant->username,
                'path' => rtrim($path, '/') . '/' . $name,
                'mode' => 0755
            ]);
            return back()->with('success', 'Directory created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        
        try {
            $this->daemon->execute('file.delete', [
                'user' => $tenant->username,
                'path' => $path
            ]);
            return back()->with('success', 'Item deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function rename(Tenant $tenant, Request $request)
    {
        $oldPath = $request->get('old_path');
        $newPath = $request->get('new_path');
        
        try {
            $this->daemon->execute('file.rename', [
                'user' => $tenant->username,
                'old_path' => $oldPath,
                'new_path' => $newPath
            ]);
            return back()->with('success', 'Item renamed successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function chmod(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        $mode = $request->get('mode'); // e.g., "755" or 755
        
        // Convert string octal to integer if needed
        if (is_string($mode)) {
            $mode = intval($mode, 8);
        }

        try {
            $this->daemon->execute('file.chmod', [
                'user' => $tenant->username,
                'path' => $path,
                'mode' => $mode
            ]);
            return back()->with('success', 'Permissions updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function download(Tenant $tenant, Request $request)
    {
        $path = $request->get('path');
        try {
            $data = $this->daemon->execute('file.read', [
                'user' => $tenant->username,
                'path' => $path
            ]);
            // Create a response with the content to download
            $filename = basename($path);
            return response($data['content'])
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
             return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function upload(Tenant $tenant, Request $request)
    {
         $path = $request->get('path');
         $file = $request->file('file');

         if (!$file) {
             return back()->withErrors(['error' => 'No file provided']);
         }

         try {
             // Read file content
             $content = file_get_contents($file->getRealPath());
             $filename = $file->getClientOriginalName();
             $targetPath = rtrim($path, '/') . '/' . $filename;

             $this->daemon->execute('file.write', [
                 'user' => $tenant->username,
                 'path' => $targetPath,
                 'content' => $content
             ]);
             return back()->with('success', 'File uploaded successfully');
         } catch (\Exception $e) {
             return back()->withErrors(['error' => $e->getMessage()]);
         }
    }

    // --- System / Admin Methods ---

    public function systemEdit(Request $request) {
        return $this->edit(new Tenant(['username' => 'admin', 'id' => 0, 'domain' => 'System']), $request);
    }

    public function systemUpdate(Request $request) {
        return $this->update(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemMkdir(Request $request) {
        return $this->createDirectory(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemDelete(Request $request) {
        return $this->delete(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemRename(Request $request) {
        return $this->rename(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemChmod(Request $request) {
        return $this->chmod(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemDownload(Request $request) {
        return $this->download(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }

    public function systemUpload(Request $request) {
        return $this->upload(new Tenant(['username' => 'admin', 'id' => 0]), $request);
    }
}
