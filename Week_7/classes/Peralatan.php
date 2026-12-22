<?php

/**
 * Entity Peralatan (lanjutan dari Week_6).
 * Hanya menyimpan data dan helper nilai; markup HTML dipindahkan ke View (MVC).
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
}
