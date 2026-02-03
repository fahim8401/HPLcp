<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Services\PanelDaemon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;

class DatabaseModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_database_servers()
    {
        $this->mock(PanelDaemon::class, function (MockInterface $mock) {
            $mock->shouldReceive('execute')
                ->with('db.server.list')
                ->andReturn([
                    ['id' => '1', 'name' => 'Test Server', 'host' => 'localhost', 'type' => 'mysql', 'port' => 3306]
                ]);
        });

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('database.servers.index'));

        $response->assertStatus(200);
        $response->assertSee('Database Servers');
        $response->assertSee('Test Server');
    }

    public function test_admin_can_add_database_server()
    {
        $this->mock(PanelDaemon::class, function (MockInterface $mock) {
            $mock->shouldReceive('execute')
                ->once()
                ->with('db.server.add', Mockery::type('array'))
                ->andReturn(['status' => 'added', 'id' => '2']);
        });

        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post(route('database.servers.store'), [
            'type' => 'mysql',
            'host' => '127.0.0.1',
            'port' => 3306,
            'username' => 'root',
            'password' => 'secret',
            'name' => 'Local MySQL'
        ]);

        $response->assertRedirect(route('database.servers.index'));
        $response->assertSessionHas('success');
    }
}
