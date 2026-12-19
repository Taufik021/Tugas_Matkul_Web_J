<?php

require_once __DIR__ . '/Peralatan.php';

/**
 * TASK 01 - TASK 03: Class KatalogBangunSewa untuk mengelola kumpulan object Peralatan
 * dan menghasilkan konten HTML secara dinamis.
 */
class KatalogBangunSewa
{
    /**
     * @param Peralatan[] $daftarAlat
     */
    public function __construct(
        private string $namaWebsite,
        private string $judulHalaman,
        private string $deskripsi,
        private array $daftarAlat = []
    ) {
    }

    public function tambahAlat(Peralatan $alat): void
    {
        $this->daftarAlat[] = $alat;
    }

    public function getNamaWebsite(): string
    {
        return $this->namaWebsite;
    }

    public function getJudulHalaman(): string
    {
        return $this->judulHalaman;
    }

    public function getDeskripsi(): string
    {
        return $this->deskripsi;
    }

    /**
     * @return Peralatan[]
     */
    public function getDaftarAlat(): array
    {
        return $this->daftarAlat;
    }

    public function getAlatUnggulan(int $index = 3): ?Peralatan
    {
        return $this->daftarAlat[$index] ?? $this->daftarAlat[0] ?? null;
    }

    public function getTotalAlat(): int
    {
        return count($this->daftarAlat);
    }

    public function getTotalTersedia(): int
    {
        $total = 0;

        foreach ($this->daftarAlat as $alat) {
            if ($alat->isTersedia()) {
                $total++;
            }
        }

        return $total;
    }

    public function getTotalHabis(): int
    {
        $total = 0;

        foreach ($this->daftarAlat as $alat) {
            if (!$alat->isTersedia()) {
                $total++;
            }
        }

        return $total;
    }

    /**
     * TASK 03: Menggabungkan HTML kartu dari setiap object Peralatan.
     */
    public function renderKatalog(): string
    {
        $html = '';

        foreach ($this->daftarAlat as $index => $alat) {
            $html .= $alat->renderKartu($index + 1) . "\n";
        }

        return $html;
    }
}
