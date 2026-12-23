<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramApiTest extends TestCase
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

    // TODO 9: Menguji endpoint API untuk daftar, tambah, detail, ubah, dan hapus program.
    public function test_api_can_list_create_show_update_and_delete_programs(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $token = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()->json('access_token');

        $this->withToken($token);

        $program = Program::create([
            'nama' => 'Program Awal',
            'deskripsi' => 'Deskripsi awal',
        ]);

        $this->withToken($this->token)->getJson('/api/programs')
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Program Awal');

        $response = $this->withToken($this->token)->post('/api/programs', [
            'nama' => 'Program Baru',
            'deskripsi' => 'Deskripsi program baru',
            'image' => UploadedFile::fake()->createWithContent(
                'program.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p8sAAAAASUVORK5CYII=')
            ),
        ])
            ->assertCreated()
            ->assertJsonPath('data.nama', 'Program Baru');
        $imagePath = $response->json('data.image');
        $this->assertIsString($imagePath);
        Storage::disk('public')->assertExists($imagePath);

        $this->getJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('id', $program->id);

        $this->withToken($this->token)->putJson("/api/programs/{$program->id}", [
            'nama' => 'Program Diubah',
            'deskripsi' => 'Deskripsi yang diperbarui',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama', 'Program Diubah');

        $this->withToken($this->token)->deleteJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertExactJson(['message' => 'Program berhasil dihapus.']);

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }

    public function test_api_rejects_an_invalid_bearer_token(): void
    {
        $this->withToken('invalidtoken')
            ->getJson('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Token is invalid.']);
    }

    public function test_api_rejects_requests_without_a_bearer_token(): void
    {
        $this->getJson('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    public function test_web_program_forms_and_crud_routes_are_available(): void
    {
        $this->get('/programs')->assertOk()->assertSee('Daftar Program');
        $this->get('/programs/create')->assertOk()->assertSee('Tambah Program');

        $program = Program::create([
            'nama' => 'Program Web',
            'deskripsi' => 'Deskripsi web',
        ]);

        $this->get("/programs/{$program->id}/edit")
            ->assertOk()
            ->assertSee('Program Web');
    }
}
