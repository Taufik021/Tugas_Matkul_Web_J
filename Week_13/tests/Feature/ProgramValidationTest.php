<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramValidationTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => 'test-signing-key']);

        User::create([
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => 'password',
        ]);

        $this->token = $this->postJson('/api/login', [
            'email' => 'api@example.com',
            'password' => 'password',
        ])->assertOk()->json('access_token');
    }

    // TODO 10: Menguji validasi field wajib dan batas 100 karakter pada API program.
    public function test_api_rejects_empty_fields_with_indonesian_validation_messages(): void
    {
        $this->withToken($this->token)->post('/api/programs', ['nama' => '', 'deskripsi' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi', 'image'])
            ->assertJsonPath('errors.nama.0', 'Nama wajib diisi')
            ->assertJsonPath('errors.deskripsi.0', 'Deskripsi wajib diisi')
            ->assertJsonPath('errors.image.0', 'Gambar program wajib diunggah.');
    }

    public function test_api_rejects_names_longer_than_100_characters_on_create_and_update(): void
    {
        $data = [
            'nama' => str_repeat('a', 101),
            'deskripsi' => 'Deskripsi valid',
        ];

        $this->withToken($this->token)->postJson('/api/programs', $data)
            ->assertUnprocessable()
            ->assertJsonPath('errors.nama.0', 'Nama maksimal 100 karakter');

        $this->withToken($this->token)->putJson('/api/programs/1', $data)
            ->assertUnprocessable()
            ->assertJsonPath('errors.nama.0', 'Nama maksimal 100 karakter');
    }

    public function test_api_update_rejects_empty_fields(): void
    {
        $this->withToken($this->token)->putJson('/api/programs/1', ['nama' => '', 'deskripsi' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);
    }
}
