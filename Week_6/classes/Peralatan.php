<?php

/**
 * TASK 01 & TASK 02: Class Peralatan dengan Encapsulation, Constructor, Property, dan Method.
 */
class Peralatan
{
    public function __construct(
        private int $id,
        private string $nama,
        private string $kategori,
        private string $deskripsi,
        private int $harga,
        private int $stok,
        private string $gambar
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getDeskripsi(): string
    {
        return $this->deskripsi;
    }

    public function getHarga(): int
    {
        return $this->harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function getGambar(): string
    {
        return $this->gambar;
    }

    public function isTersedia(): bool
    {
        return $this->stok > 0;
    }

    public function getStatusLabel(): string
    {
        return $this->isTersedia() ? 'Tersedia' : 'Stok Habis';
    }

    public function getStatusBadgeClass(): string
    {
        return $this->isTersedia()
            ? 'bg-green-100 text-green-700'
            : 'bg-red-100 text-red-700';
    }

    public function getHargaFormatted(): string
    {
        return 'Rp' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * TASK 03: Menghasilkan konten HTML kartu alat secara dinamis dari object.
     */
    public function renderKartu(int $nomorUrut): string
    {
        $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $nama = $escape($this->nama);
        $kategori = $escape($this->kategori);
        $deskripsi = $escape($this->deskripsi);
        $gambar = $escape($this->gambar);
        $status = $escape($this->getStatusLabel());
        $badgeClass = $this->getStatusBadgeClass();
        $hargaFormatted = $escape($this->getHargaFormatted());
        $stok = $this->stok;

        if ($this->isTersedia()) {
            $tombolAksi = <<<HTML
<a
    href="#kontak"
    class="block rounded-full bg-[#183a32] px-4 py-3 text-center text-sm font-bold text-white transition hover:bg-[#245447]"
>
    Ajukan Sewa
</a>
HTML;
        } else {
            $tombolAksi = <<<HTML
<button
    type="button"
    disabled
    class="w-full cursor-not-allowed rounded-full bg-gray-200 px-4 py-3 text-sm font-bold text-gray-500"
>
    Stok Tidak Tersedia
</button>
HTML;
        }

        return <<<HTML
<article class="flex flex-col overflow-hidden rounded-3xl border border-[#e7ebe4] bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

    <div class="flex items-center justify-between px-5 pt-5">
        <span class="text-sm font-bold text-[#65756c]">
            Alat #{$nomorUrut}
        </span>

        <span class="rounded-full px-3 py-1 text-xs font-bold {$badgeClass}">
            {$status}
        </span>
    </div>

    <img
        src="{$gambar}"
        alt="{$nama}"
        class="mt-3 h-48 w-full bg-[#f7f8f4] object-contain p-4"
        loading="lazy"
    >

    <div class="flex flex-1 flex-col p-5">

        <p class="mb-2 text-xs font-extrabold uppercase tracking-widest text-[#e88b36]">
            {$kategori}
        </p>

        <h3 class="mb-3 text-xl font-extrabold text-[#183a32]">
            {$nama}
        </h3>

        <p class="mb-5 flex-1 text-sm leading-6 text-[#65756c]">
            {$deskripsi}
        </p>

        <div class="mb-5 flex items-end justify-between gap-3 border-t border-[#edf0e9] pt-4">
            <div>
                <p class="text-xs text-[#65756c]">Harga sewa</p>
                <p class="text-lg font-extrabold text-[#183a32]">
                    {$hargaFormatted}
                </p>
                <p class="text-xs text-[#65756c]">per hari</p>
            </div>

            <div class="text-right">
                <p class="text-xs text-[#65756c]">Stok alat</p>
                <p class="font-bold text-[#183a32]">
                    {$stok} unit
                </p>
            </div>
        </div>

        {$tombolAksi}

    </div>
</article>
HTML;
    }
}
