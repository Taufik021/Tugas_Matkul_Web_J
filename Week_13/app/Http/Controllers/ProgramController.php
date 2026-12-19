<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// TODO 1: Menangani CRUD program dan mengembalikan response API dalam format JSON.

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = Program::query()->orderBy('id')->get();

        if ($this->isApiRequest($request)) {
            return response()->json(['data' => $programs]);
        }

        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        return view('programs.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProgram($request, true);
        $image = $validated['image'];
        unset($validated['image']);
        $validated['image'] = $this->storeProgramImage($image);

        $program = Program::create($validated);

        if ($this->isApiRequest($request)) {
            return response()->json(['data' => $program], 201);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function show($id)
    {
        return response()->json(Program::findOrFail($id));
    }

    public function edit($id)
    {
        $program = Program::findOrFail($id);

        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validateProgram($request);

        $program = Program::findOrFail($id);
        $oldImage = $program->image;
        $image = $validated['image'] ?? null;
        unset($validated['image']);

        if ($image) {
            $validated['image'] = $this->storeProgramImage($image);
        }

        $program->update($validated);

        if ($image && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        if ($this->isApiRequest($request)) {
            return response()->json(['data' => $program]);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $image = $program->image;
        $program->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        if ($this->isApiRequest($request)) {
            return response()->json(['message' => 'Program berhasil dihapus.']);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    private function isApiRequest(Request $request): bool
    {
        return $request->is('api/*');
    }

    private function validateProgram(Request $request, bool $requireImage = false): array
    {
        if ($this->isApiRequest($request)) {
            $request->headers->set('Accept', 'application/json');
        }

        $rules = [
            'nama' => 'required|max:100',
            'deskripsi' => 'required',
            'image' => $requireImage ? 'required|image|max:2048' : 'nullable|image|max:2048',
        ];

        return $request->validate($rules, [
            'nama.required' => 'Nama wajib diisi',
            'nama.max' => 'Nama maksimal 100 karakter',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'image.required' => 'Gambar program wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2048 KB.',
        ]);
    }

    private function storeProgramImage(UploadedFile $image): string
    {
        $path = $image->store('programs', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gambar program gagal disimpan.');
        }

        return $path;
    }
}
