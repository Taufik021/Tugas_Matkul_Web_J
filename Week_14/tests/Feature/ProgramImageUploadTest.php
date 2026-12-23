<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_upload_is_saved_and_displayed_with_the_program(): void
    {
        Storage::fake('public');

        $this->get(route('programs.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->post(route('programs.store'), [
            'nama' => 'Program Gambar',
            'deskripsi' => 'Program dengan gambar.',
            'image' => $this->pngUpload(),
        ])->assertRedirect(route('programs.index'));

        $program = Program::firstOrFail();
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee(asset('storage/' . $program->image))
            ->assertSee('alt="Program Program Gambar - BangunSewa"', false);
    }

    public function test_web_can_edit_and_delete_the_program_image(): void
    {
        Storage::fake('public');

        $this->post(route('programs.store'), [
            'nama' => 'Program Awal',
            'deskripsi' => 'Deskripsi awal.',
            'image' => $this->pngUpload(),
        ])->assertRedirect(route('programs.index'));

        $program = Program::firstOrFail();
        $originalImage = $program->image;

        $this->get(route('programs.edit', $program))
            ->assertOk()
            ->assertSee('name="image"', false)
            ->assertSee(asset('storage/' . $originalImage));

        $this->put(route('programs.update', $program), [
            'nama' => 'Program Diedit',
            'deskripsi' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('programs.index'));

        $program->refresh();
        $this->assertSame($originalImage, $program->image);
        Storage::disk('public')->assertExists($originalImage);

        $this->delete(route('programs.destroy', $program))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($originalImage);
    }

    public function test_web_upload_requires_an_image_and_limits_it_to_2048_kb(): void
    {
        $data = [
            'nama' => 'Program Gambar',
            'deskripsi' => 'Program dengan gambar.',
        ];

        $this->from(route('programs.create'))
            ->post(route('programs.store'), $data)
            ->assertRedirect(route('programs.create'))
            ->assertSessionHasErrors([
                'image' => 'Gambar program wajib diunggah.',
            ]);

        $this->from(route('programs.create'))
            ->post(route('programs.store'), $data + [
                'image' => UploadedFile::fake()->createWithContent('bukan-gambar.txt', 'teks biasa'),
            ])
            ->assertSessionHasErrors([
                'image' => 'File yang diunggah harus berupa gambar.',
            ]);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p8sAAAAASUVORK5CYII=');
        $largePng = $png . str_repeat('x', (2049 * 1024) - strlen($png));

        $this->from(route('programs.create'))
            ->post(route('programs.store'), $data + [
                'image' => UploadedFile::fake()->createWithContent('gambar-besar.png', $largePng),
            ])
            ->assertSessionHasErrors([
                'image' => 'Ukuran gambar maksimal 2048 KB.',
            ]);
    }

    private function pngUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'program.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p8sAAAAASUVORK5CYII=')
        );
    }
}
