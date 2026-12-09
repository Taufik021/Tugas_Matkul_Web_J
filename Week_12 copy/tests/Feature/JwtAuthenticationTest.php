<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => 'test-signing-key']);

        User::create([
            'name' => 'Demo User',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);
    }

    public function test_login_returns_a_bearer_token_for_valid_credentials(): void
    {
        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type'])
            ->assertJsonPath('token_type', 'bearer');
    }

    public function test_login_rejects_unknown_users_and_incorrect_passwords(): void
    {
        $this->postJson('/api/login', [
            'email' => 'missing@example.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Email atau password salah.');

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Email atau password salah.');
    }

    public function test_program_api_requires_a_valid_jwt(): void
    {
        $this->getJson('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthenticated.']);

        $this->withToken('not-a-valid-token')->getJson('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Token is invalid.']);

        $token = $this->loginAndGetToken();
        $this->withToken($token)->getJson('/api/programs')
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }

    public function test_every_protected_program_operation_rejects_requests_without_a_token(): void
    {
        $this->getJson('/api/programs')->assertUnauthorized();
        $this->postJson('/api/programs', [])->assertUnauthorized();
        $this->putJson('/api/programs/1', [])->assertUnauthorized();
        $this->deleteJson('/api/programs/1')->assertUnauthorized();
    }

    public function test_expired_tokens_are_rejected(): void
    {
        $issuedAt = now();
        Carbon::setTestNow($issuedAt);

        try {
            $token = $this->loginAndGetToken();
            Carbon::setTestNow($issuedAt->copy()->addMinutes(61));

            $this->withToken($token)->getJson('/api/programs')
                ->assertUnauthorized()
                ->assertExactJson(['message' => 'Token is invalid.']);
        } finally {
            Carbon::setTestNow();
        }
    }

    private function loginAndGetToken(): string
    {
        return $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])->assertOk()->json('access_token');
    }
}
