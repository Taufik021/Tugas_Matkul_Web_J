<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8f4">
    <meta name="description" content="Daftar program unggulan BangunSewa untuk dukungan pelatihan, kesehatan, dan proyek konstruksi.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/programs') }}">
    <title>Daftar Program | BangunSewa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f7f8f4] font-sans text-[#243047]">
    <header class="sticky top-0 z-10 border-b border-[#e8e9e2] bg-[#f7f8f4]/95 backdrop-blur">
        <div class="mx-auto flex min-h-[76px] w-[90%] max-w-[1180px] items-center justify-between gap-4">
            <a href="{{ route('tools.index') }}" class="text-2xl font-extrabold tracking-tight text-[#183a32]">
                Bangun<span class="text-[#e88b36]">Sewa.</span>
            </a>
            <nav class="flex items-center gap-3">
                <a href="{{ route('tools.index') }}" class="hidden rounded-full px-4 py-2 font-semibold text-[#52645a] hover:bg-white sm:inline-flex">
                    Katalog alat
                </a>
                <a href="{{ route('programs.create') }}" class="rounded-full bg-[#183a32] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#245447]">
                    + Tambah program
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-[90%] max-w-[1180px] py-12 sm:py-16">
        <section class="mb-9 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="mb-3 text-xs font-extrabold uppercase tracking-[1.8px] text-[#e88b36]">Kelola konten</p>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#183a32] sm:text-5xl">Daftar Program</h1>
                <p class="mt-3 max-w-2xl leading-7 text-[#65756c]">Tambah dan kelola program. Gambar yang diunggah akan tampil pada kartu program.</p>
            </div>
            <p class="text-sm font-semibold text-[#65756c]">{{ $programs->count() }} program</p>
        </section>

        @if (session('success'))
            <div role="status" class="mb-7 rounded-2xl border border-[#cfe3d3] bg-[#edf7ef] px-5 py-4 font-semibold text-[#245447]">
                {{ session('success') }}
            </div>
        @endif

        @if ($programs->isEmpty())
            <section class="rounded-3xl border border-dashed border-[#cfd8ce] bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#f1f5ee] text-3xl" aria-hidden="true">＋</div>
                <h2 class="text-2xl font-extrabold text-[#183a32]">Belum ada program</h2>
                <p class="mx-auto mt-2 max-w-md leading-7 text-[#65756c]">Tambahkan program pertama dan pilih gambar langsung dari perangkatmu.</p>
                <a href="{{ route('programs.create') }}" class="mt-6 inline-flex rounded-full bg-[#183a32] px-6 py-3 font-bold text-white transition hover:bg-[#245447]">
                    Tambah program pertama
                </a>
            </section>
        @else
            <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="group overflow-hidden rounded-3xl border border-[#e7ebe4] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        @if ($program->image)
                            <img
                                src="{{ asset('storage/' . $program->image) }}"
                                alt="Program {{ $program->nama }} - BangunSewa"
                                width="400"
                                height="224"
                                loading="lazy"
                                decoding="async"
                                class="h-56 w-full bg-[#f1f5ee] object-cover"
                            >
                        @else
                            <div class="flex h-56 items-center justify-center bg-[#f1f5ee] text-sm font-semibold text-[#8a988e]">Belum ada gambar</div>
                        @endif
                        <div class="p-6">
                            <p class="mb-1 text-xs font-semibold text-[#52645a]">/program/{{ \Illuminate\Support\Str::slug($program->nama) }}</p>
                            <h2 class="text-xl font-extrabold text-[#183a32]">{{ $program->nama }}</h2>
                            <p class="mt-2 min-h-12 whitespace-pre-line leading-6 text-[#65756c]">{{ $program->deskripsi }}</p>
                            <div class="mt-6 flex items-center gap-3 border-t border-[#edf0e9] pt-5">
                                <a href="{{ route('programs.edit', $program) }}" class="inline-flex rounded-full border border-[#dce5da] px-5 py-2.5 text-sm font-bold text-[#183a32] transition hover:bg-[#f1f5ee]">
                                    Edit
                                </a>
                                <form action="{{ route('programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-full px-4 py-2.5 text-sm font-bold text-[#a44836] transition hover:bg-[#fff1ed]">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </main>

    <footer class="border-t border-[#e8e9e2] bg-white py-6 text-center text-sm text-[#65756c]">
        BangunSewa · Kelola program dengan mudah
    </footer>
</body>
</html>
