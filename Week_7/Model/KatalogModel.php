<?php

require_once __DIR__ . '/../classes/Peralatan.php';

/**
 * TASK 01: Model BangunSewa (KatalogModel).
 * Bertanggung jawab mengelola data aplikasi (metadata website, daftar objek Peralatan,
 * pencarian, filter kategori, dan statistik stok) tanpa logika tampilan HTML.
 */
class KatalogModel
{
    private string $namaWebsite = 'BangunSewa';
    private string $judulHalaman = 'Katalog Alat Bangunan';
    private string $deskripsi = 'Sewa alat bangunan dengan mudah untuk kebutuhan proyek dan renovasi.';

    /**
     * @var Peralatan[]
     */
    private array $daftarAlat;

    public function __construct()
    {
        // Data dilanjutkan dari Week_6/data.php
        $this->daftarAlat = [
            new Peralatan(
                1,
                'Bor Tangan',
                'Alat Listrik',
                'Bor listrik untuk membuat lubang pada kayu, logam, dan dinding.',
                50000,
                8,
                'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/85/Cordless_Power_Drill_%2849253538983%29.jpg/960px-Cordless_Power_Drill_%2849253538983%29.jpg'
            ),
            new Peralatan(
                2,
                'Gerinda Tangan',
                'Alat Listrik',
                'Gerinda untuk memotong dan menghaluskan material bangunan.',
                45000,
                5,
                'https://upload.wikimedia.org/wikipedia/commons/a/ab/Angle_Grinder_-_unbranded.jpg'
            ),
            new Peralatan(
                3,
                'Tangga Aluminium',
                'Alat Akses',
                'Tangga aluminium untuk pekerjaan pada area yang lebih tinggi.',
                35000,
                0,
                'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/de/1619Men_of_the_Philippines_with_aluminum_step_ladders_18.jpg/960px-1619Men_of_the_Philippines_with_aluminum_step_ladders_18.jpg'
            ),
            new Peralatan(
                4,
                'Mesin Molen Beton',
                'Alat Konstruksi',
                'Mesin pengaduk semen, pasir, dan air untuk membuat beton.',
                250000,
                3,
                'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/ea/Cement_mixer2.jpg/960px-Cement_mixer2.jpg'
            ),
            new Peralatan(
                5,
                'Jack Hammer',
                'Alat Listrik',
                'Mesin penghancur beton untuk pekerjaan pembongkaran dan renovasi.',
                200000,
                2,
                'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1f/Jackhammer.jpg/960px-Jackhammer.jpg'
            ),
            new Peralatan(
                6,
                'Mesin Pemotong Keramik',
                'Alat Potong',
                'Alat untuk memotong keramik sesuai ukuran pemasangan.',
                75000,
                6,
                'https://upload.wikimedia.org/wikipedia/commons/1/14/Ceramic-tile-cutter.jpg'
            ),
        ];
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
     * Mengambil seluruh objek Peralatan.
     *
     * @return Peralatan[]
     */
    public function getAll(): array
    {
        return $this->daftarAlat;
    }

    /**
     * Mengambil daftar kategori unik dari katalog.
     *
     * @return string[]
     */
    public function getKategoriList(): array
    {
        $kategori = [];

        foreach ($this->daftarAlat as $alat) {
            if (!in_array($alat->getKategori(), $kategori, true)) {
                $kategori[] = $alat->getKategori();
            }
        }

        return $kategori;
    }

    /**
     * Menyaring daftar alat berdasarkan kategori dan/atau kata kunci.
     *
     * @return Peralatan[]
     */
    public function filter(string $kategori = '', string $keyword = ''): array
    {
        $kategoriBersih = mb_strtolower(trim($kategori), 'UTF-8');
        $keywordBersih = mb_strtolower(trim($keyword), 'UTF-8');

        return array_values(array_filter(
            $this->daftarAlat,
            static function (Peralatan $alat) use ($kategoriBersih, $keywordBersih): bool {
                $cocokKategori = $kategoriBersih === ''
                    || mb_strtolower($alat->getKategori(), 'UTF-8') === $kategoriBersih;

                $cocokKeyword = $keywordBersih === ''
                    || str_contains(mb_strtolower($alat->getNama(), 'UTF-8'), $keywordBersih)
                    || str_contains(mb_strtolower($alat->getDeskripsi(), 'UTF-8'), $keywordBersih)
                    || str_contains(mb_strtolower($alat->getKategori(), 'UTF-8'), $keywordBersih);

                return $cocokKategori && $cocokKeyword;
            }
        ));
    }

    /**
     * Mencari satu objek Peralatan berdasarkan ID.
     */
    public function findById(int $id): ?Peralatan
    {
        foreach ($this->daftarAlat as $alat) {
            if ($alat->getId() === $id) {
                return $alat;
            }
        }

        return null;
    }

    /**
     * Mengambil alat unggulan untuk ditampilkan pada bagian hero.
     */
    public function getAlatUnggulan(int $index = 3): ?Peralatan
    {
        return $this->daftarAlat[$index] ?? $this->daftarAlat[0] ?? null;
    }

    /**
     * Menghitung ringkasan statistik katalog dari seluruh data alat.
     *
     * @return array{total: int, tersedia: int, habis: int}
     */
    public function getStatistik(): array
    {
        $tersedia = 0;
        $habis = 0;

        foreach ($this->daftarAlat as $alat) {
            if ($alat->isTersedia()) {
                $tersedia++;
            } else {
                $habis++;
            }
        }

        return [
            'total' => count($this->daftarAlat),
            'tersedia' => $tersedia,
            'habis' => $habis,
        ];
    }
}
