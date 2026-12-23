<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class AdminToolController extends Controller
{
    public function index(): View
    {
        $tools = Tool::query()
            ->with(['category', 'blockingRentals'])
            ->withCount('rentalRequests')
            ->orderBy('id')
            ->get();

        return view('admin.tools.index', compact('tools'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.tools.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTool($request, true);

        $imagePath = $this->storeToolImage($validated['image']);

        Tool::create([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
            'price_per_day' => (int) $validated['price_per_day'],
            'stock' => (int) $validated['stock'],
            'image_url' => '/storage/' . $imagePath,
            'image_source' => 'BangunSewa',
        ]);

        return redirect()
            ->route('admin.tools.index')
            ->with('success', 'Alat bangunan berhasil ditambahkan ke katalog sewa.');
    }

    public function edit(Tool $tool): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool): RedirectResponse
    {
        $validated = $this->validateTool($request, false);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
            'price_per_day' => (int) $validated['price_per_day'],
            'stock' => (int) $validated['stock'],
        ];

        $oldStoragePath = $this->extractLocalStoragePath($tool->image_url);

        if (! empty($validated['image'])) {
            $newImagePath = $this->storeToolImage($validated['image']);
            $data['image_url'] = '/storage/' . $newImagePath;
            $data['image_source'] = 'BangunSewa';
        }

        $tool->update($data);

        if (! empty($validated['image']) && $oldStoragePath && ! $this->isSharedWithProgram($oldStoragePath)) {
            Storage::disk('public')->delete($oldStoragePath);
        }

        return redirect()
            ->route('admin.tools.index')
            ->with('success', "Alat \"{$tool->name}\" berhasil diperbarui.");
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        if ($tool->rentalRequests()->exists()) {
            return back()->with('error', "Alat \"{$tool->name}\" tidak bisa dihapus karena memiliki riwayat transaksi penyewaan.");
        }

        $oldStoragePath = $this->extractLocalStoragePath($tool->image_url);
        $name = $tool->name;
        $tool->delete();

        if ($oldStoragePath && ! $this->isSharedWithProgram($oldStoragePath)) {
            Storage::disk('public')->delete($oldStoragePath);
        }

        return redirect()
            ->route('admin.tools.index')
            ->with('success', "Alat \"{$name}\" berhasil dihapus dari katalog.");
    }

    private function validateTool(Request $request, bool $requireImage): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'price_per_day' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => $requireImage
                ? ['required', 'image', 'max:2048']
                : ['nullable', 'image', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori alat wajib dipilih.',
            'name.required' => 'Nama alat wajib diisi.',
            'price_per_day.required' => 'Harga sewa per hari wajib diisi.',
            'price_per_day.min' => 'Harga sewa minimal Rp1.000 per hari.',
            'stock.required' => 'Jumlah stok unit wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa angka bulat.',
            'stock.min' => 'Jumlah stok minimal 0 unit.',
            'description.required' => 'Deskripsi alat wajib diisi.',
            'image.required' => 'Foto alat wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran foto maksimal 2048 KB.',
        ]);
    }

    private function storeToolImage(UploadedFile $image): string
    {
        $path = $image->store('tools', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Foto alat gagal disimpan.');
        }

        return $path;
    }

    private function extractLocalStoragePath(?string $imageUrl): ?string
    {
        if (! $imageUrl || ! str_starts_with($imageUrl, '/storage/')) {
            return null;
        }

        return substr($imageUrl, strlen('/storage/'));
    }

    private function isSharedWithProgram(string $storagePath): bool
    {
        return str_starts_with($storagePath, 'programs/');
    }
}
