<?php

namespace Tests\Feature;

use App\Models\Program;
<<<<<<< HEAD
use App\Models\User;
=======
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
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

=======
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
    // TODO 9: Menguji endpoint API untuk daftar, tambah, detail, ubah, dan hapus program.
    public function test_api_can_list_create_show_update_and_delete_programs(): void
    {
        $program = Program::create([
            'nama' => 'Program Awal',
            'deskripsi' => 'Deskripsi awal',
        ]);

<<<<<<< HEAD
        $this->withToken($this->token)->getJson('/api/programs')
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Program Awal');

        $this->withToken($this->token)->postJson('/api/programs', [
=======
        $this->getJson('/api/programs')
            ->assertOk()
            ->assertJsonFragment(['nama' => 'Program Awal']);

        $this->postJson('/api/programs', [
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
            'nama' => 'Program Baru',
            'deskripsi' => 'Deskripsi program baru',
        ])
            ->assertCreated()
<<<<<<< HEAD
            ->assertJsonPath('data.nama', 'Program Baru');
=======
            ->assertJsonPath('nama', 'Program Baru');
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db

        $this->getJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('id', $program->id);

<<<<<<< HEAD
        $this->withToken($this->token)->putJson("/api/programs/{$program->id}", [
=======
        $this->putJson("/api/programs/{$program->id}", [
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
            'nama' => 'Program Diubah',
            'deskripsi' => 'Deskripsi yang diperbarui',
        ])
            ->assertOk()
<<<<<<< HEAD
            ->assertJsonPath('data.nama', 'Program Diubah');

        $this->withToken($this->token)->deleteJson("/api/programs/{$program->id}")
=======
            ->assertJsonPath('nama', 'Program Diubah');

        $this->deleteJson("/api/programs/{$program->id}")
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
            ->assertOk()
            ->assertExactJson(['message' => 'Program berhasil dihapus.']);

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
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
