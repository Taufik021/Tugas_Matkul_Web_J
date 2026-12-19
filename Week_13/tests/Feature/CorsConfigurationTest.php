<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorsConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_allowed_frontend_origin_receives_cors_headers(): void
    {
        config(['jwt.secret' => 'test-signing-key']);

        User::create([
            'name' => 'CORS User',
            'email' => 'cors@example.com',
            'password' => 'password',
        ]);

        $token = $this->postJson('/api/login', [
            'email' => 'cors@example.com',
            'password' => 'password',
        ])->assertOk()->json('access_token');

        $response = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Authorization' => "Bearer {$token}",
        ])->getJson('/api/programs');

        $response->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');
    }

    public function test_unregistered_origin_does_not_receive_cors_allow_origin_header(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://evil.example',
        ])->getJson('/api/programs');

        $response->assertUnauthorized();
        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
    }
}
