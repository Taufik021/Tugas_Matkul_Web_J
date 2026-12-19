<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8f4">
    <meta name="description" content="Perbarui informasi dan gambar program {{ $program->nama }} di BangunSewa.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ url('/programs/' . $program->id . '/edit') }}">
    <title>Edit Program {{ $program->nama }} | BangunSewa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f7f8f4] font-sans text-[#243047]">
    <header class="border-b border-[#e8e9e2] bg-[#f7f8f4]">
        <div class="mx-auto flex min-h-[76px] w-[90%] max-w-[900px] items-center justify-between gap-4">
            <a href="{{ route('tools.index') }}" class="text-2xl font-extrabold tracking-tight text-[#183a32]">
                Bangun<span class="text-[#e88b36]">Sewa.</span>
            </a>
            <a href="{{ route('programs.index') }}" class="rounded-full px-4 py-2 font-semibold text-[#52645a] transition hover:bg-white">
                ← Daftar program
            </a>
        </div>
    </header>

    <main class="mx-auto w-[90%] max-w-[760px] py-10 sm:py-14">
        <p class="mb-3 text-xs font-extrabold uppercase tracking-[1.8px] text-[#e88b36]">Perbarui konten</p>
        <h1 class="text-4xl font-extrabold tracking-tight text-[#183a32]">Edit program</h1>
        <p class="mt-3 leading-7 text-[#65756c]">Ubah detail program atau pilih gambar baru. Gambar lama tetap digunakan jika tidak diganti.</p>

        <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-6 rounded-3xl border border-[#e7ebe4] bg-white p-6 shadow-sm sm:p-9">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="mb-2 block text-sm font-bold text-[#283c32]">Nama program</label>
                <input id="nama" name="nama" value="{{ old('nama', $program->nama) }}" maxlength="100" required
                    class="w-full rounded-xl border border-[#dfe5dc] bg-white px-4 py-3 outline-none transition focus:border-[#35634f] focus:ring-4 focus:ring-[#35634f]/10">
                @error('nama') <p role="alert" class="mt-2 text-sm font-semibold text-[#b34432]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-bold text-[#283c32]">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required
                    class="w-full resize-y rounded-xl border border-[#dfe5dc] bg-white px-4 py-3 leading-6 outline-none transition focus:border-[#35634f] focus:ring-4 focus:ring-[#35634f]/10">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                @error('deskripsi') <p role="alert" class="mt-2 text-sm font-semibold text-[#b34432]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-[#283c32]">Gambar saat ini</label>
                @if ($program->image)
                    <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}" class="mb-4 max-h-72 w-full rounded-2xl bg-[#f1f5ee] object-contain">
                @else
                    <p class="mb-4 rounded-xl bg-[#f8faf6] p-4 text-sm text-[#65756c]">Belum ada gambar untuk program ini.</p>
                @endif

                <label for="image" class="mb-2 block text-sm font-bold text-[#283c32]">Ganti gambar <span class="font-normal text-[#65756c]">(opsional)</span></label>
                <label for="image" class="flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed border-[#d5dfd4] bg-[#f8faf6] px-5 py-7 text-center transition hover:border-[#62836a] hover:bg-[#f1f5ee]">
                    <span class="mb-2 flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-2xl shadow-sm" aria-hidden="true">↑</span>
                    <span class="font-bold text-[#183a32]">Klik untuk memilih gambar pengganti</span>
                    <span class="mt-1 text-sm text-[#65756c]">Format gambar · Maksimal 2048 KB</span>
                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                </label>
                <p id="image-name" class="mt-2 hidden text-sm font-semibold text-[#35634f]"></p>
                <img id="image-preview" alt="Pratinjau gambar pengganti" class="mt-4 hidden max-h-72 w-full rounded-2xl bg-[#f1f5ee] object-contain">
                @error('image') <p role="alert" class="mt-2 text-sm font-semibold text-[#b34432]">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#edf0e9] pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('programs.index') }}" class="rounded-full border border-[#dce5da] px-6 py-3 text-center font-bold text-[#52645a] transition hover:bg-[#f8faf6]">
                    Batal
                </a>
                <button type="submit" class="rounded-full bg-[#183a32] px-7 py-3 font-bold text-white transition hover:bg-[#245447]">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </main>

    <script>
        const imageInput = document.getElementById('image');
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            const preview = document.getElementById('image-preview');
            const name = document.getElementById('image-name');

            if (!file) {
                preview.classList.add('hidden');
                name.classList.add('hidden');
                return;
            }

            name.textContent = file.name;
            name.classList.remove('hidden');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    </script>
</body>
</html>
