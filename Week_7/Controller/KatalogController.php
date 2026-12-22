<?php

require_once __DIR__ . '/../Model/KatalogModel.php';

/**
 * TASK 02 & TASK 03: Controller BangunSewa (KatalogController).
 * Mengatur alur: User -> Request -> KatalogController -> Process (Model) -> View.
 */
class KatalogController
{
    private KatalogModel $model;

    public function __construct(?KatalogModel $model = null)
    {
        $this->model = $model ?? new KatalogModel();
    }

    /**
     * Menerima request dari front controller (index.php) dan mengarahkan
     * ke method Controller yang sesuai.
     */
    public function handleRequest(): void
    {
        $action = trim((string) ($_GET['action'] ?? 'index'));

        switch ($action) {
            case '':
            case 'index':
                $this->index();
                break;

            case 'process':
                $filters = [
                    'kategori' => (string) ($_GET['kategori'] ?? ''),
                    'q' => (string) ($_GET['q'] ?? ''),
                ];
                $data = $this->process($filters);
                $data['isFilterDiproses'] = true;
                $this->render('katalog-page', $data);
                break;

            case 'show':
                $this->show();
                break;

            default:
                http_response_code(404);
                $this->render('detail-page', [
                    'namaWebsite' => $this->model->getNamaWebsite(),
                    'judulHalaman' => 'Halaman Tidak Ditemukan',
                    'deskripsi' => $this->model->getDeskripsi(),
                    'alat' => null,
                    'pesanError' => 'Aksi "' . $action . '" tidak tersedia.',
                ]);
                break;
        }
    }

    /**
     * Menampilkan halaman utama katalog BangunSewa.
     */
    public function index(): void
    {
        $filters = [
            'kategori' => (string) ($_GET['kategori'] ?? ''),
            'q' => (string) ($_GET['q'] ?? ''),
        ];

        $data = $this->process($filters);
        $this->render('katalog-page', $data);
    }

    /**
     * Menampilkan halaman detail satu alat berdasarkan parameter id.
     */
    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $alat = ($id === false || $id === null || $id < 1)
            ? null
            : $this->model->findById($id);

        $pesanError = null;
        if ($alat === null) {
            http_response_code(404);
            $pesanError = 'Alat yang Anda cari tidak ditemukan dalam katalog.';
        }

        $this->render('detail-page', [
            'namaWebsite' => $this->model->getNamaWebsite(),
            'judulHalaman' => $alat !== null
                ? 'Detail ' . $alat->getNama()
                : 'Alat Tidak Ditemukan',
            'deskripsi' => $this->model->getDeskripsi(),
            'alat' => $alat,
            'pesanError' => $pesanError,
        ]);
    }

    /**
     * Mengambil dan mengolah data dari Model sebelum dikirim ke View.
     *
     * @param array{kategori?: string, q?: string} $filters
     * @return array<string, mixed>
     */
    public function process(array $filters = []): array
    {
        $kategori = trim((string) ($filters['kategori'] ?? ''));
        $keyword = trim((string) ($filters['q'] ?? ''));

        $daftarAlat = $this->model->filter($kategori, $keyword);
        $statistik = $this->model->getStatistik();

        return [
            'namaWebsite' => $this->model->getNamaWebsite(),
            'judulHalaman' => $this->model->getJudulHalaman(),
            'deskripsi' => $this->model->getDeskripsi(),
            'alatUnggulan' => $this->model->getAlatUnggulan(3),
            'daftarKategori' => $this->model->getKategoriList(),
            'daftarAlat' => $daftarAlat,
            'jumlahHasil' => count($daftarAlat),
            'statistik' => $statistik,
            'kategoriAktif' => $kategori,
            'keywordAktif' => $keyword,
            'isFilterDiproses' => ($kategori !== '' || $keyword !== ''),
        ];
    }

    /**
     * Memuat template View dengan data yang sudah diproses Controller.
     *
     * @param array<string, mixed> $data
     */
    private function render(string $viewName, array $data = []): void
    {
        $viewPath = __DIR__ . '/../View/' . $viewName . '.php';

        if (!is_file($viewPath)) {
            http_response_code(500);
            echo 'View tidak ditemukan.';
            return;
        }

        extract($data, EXTR_SKIP);
        require $viewPath;
    }
}
