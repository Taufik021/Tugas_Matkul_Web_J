<?php

require_once __DIR__ . '/classes/Peralatan.php';
require_once __DIR__ . '/classes/KatalogBangunSewa.php';

/**
 * TASK 01 & TASK 02: Instansiasi object Peralatan dan KatalogBangunSewa
 * dari data lanjutan Week_5.
 */
$daftarAlat = [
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

$katalog = new KatalogBangunSewa(
    'BangunSewa',
    'Katalog Alat Bangunan',
    'Sewa alat bangunan dengan mudah untuk kebutuhan proyek dan renovasi.',
    $daftarAlat
);
