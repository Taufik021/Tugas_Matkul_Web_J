<?php

require_once __DIR__ . '/data/data_menu.php';
require_once __DIR__ . '/helpers/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    if (($_GET['simulate_error'] ?? '') === '1') {
        http_response_code(500);
        echo json_encode(
            [
                'status' => 500,
                'message' => 'Gagal mengambil data dari server.',
                'error' => 'Simulasi gangguan API untuk pengujian error handling.'
            ],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        return;
    }

    $tools = getDataMenu();

    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $requestedId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $matchedTool = null;

        if ($requestedId !== false) {
            foreach ($tools as $item) {
                if ((int) ($item['id'] ?? 0) === $requestedId) {
                    $matchedTool = $item;
                    break;
                }
            }
        }

        if ($matchedTool === null) {
            http_response_code(404);
            echo json_encode(
                [
                    'status' => 404,
                    'message' => 'Data tidak ditemukan'
                ],
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
            return;
        }

        echo json_encode(
            [
                'status' => 200,
                'message' => 'Data alat berhasil ditemukan.',
                'tool' => $matchedTool
            ],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        return;
    }

    $category = trim((string) ($_GET['kategori'] ?? ''));
    $keyword = trim((string) ($_GET['q'] ?? ''));
    $tools = saringMenuByKategori($tools, $category);
    $tools = saringMenu($tools, $keyword);

    echo json_encode(
        [
            'status' => 200,
            'message' => 'Data berhasil dimuat.',
            'total' => count($tools),
            'tools' => $tools
        ],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );
} catch (JsonException | RuntimeException | UnexpectedValueException $error) {
    http_response_code(500);
    echo json_encode(
        [
            'status' => 500,
            'message' => 'Data katalog gagal dimuat.',
            'error' => $error->getMessage()
        ],
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
}
