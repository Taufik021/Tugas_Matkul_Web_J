<?php

/**
 * TASK 01 & TASK 03: View halaman detail alat BangunSewa.
 * Menampilkan detail satu objek Peralatan dari KatalogController::show().
 */
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $escape($deskripsi) ?>">
    <title><?= $escape($judulHalaman) ?> - <?= $escape($namaWebsite) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #f7f8f4;
        }
    </style>
</head>

<body class="font-sans leading-relaxed text-[#243047]">

<header class="sticky top-0 z-20 border-b border-[#e8e9e2] bg-[#f7f8f4]/95 backdrop-blur">
    <nav class="mx-auto flex min-h-[76px] w-[90%] max-w-[1180px] items-center justify-between gap-5">
        <a href="index.php" class="text-2xl font-extrabold tracking-tight text-[#183a32]">
            Bangun<span class="text-[#e88b36]">Sewa.</span>
        </a>

        <a href="index.php#katalog" class="text-sm font-semibold text-[#53645c] hover:text-[#e88b36]">
            ← Kembali ke Katalog
        </a>
    </nav>
</header>

<main class="mx-auto w-[90%] max-w-[1180px] py-14">

    <?php if ($alat === null): ?>
        <section class="mx-auto max-w-xl rounded-3xl border border-[#e7ebe4] bg-white p-10 text-center shadow-sm">
            <p class="mb-3 text-xs font-extrabold uppercase tracking-widest text-red-600">
                404 Not Found
            </p>
            <h1 class="mb-4 text-3xl font-extrabold text-[#183a32]">
                <?= $escape($judulHalaman) ?>
            </h1>
            <p class="mb-7 text-[#65756c]">
                <?= $escape($pesanError ?? 'Data yang diminta tidak tersedia.') ?>
            </p>
            <a
                href="index.php#katalog"
                class="inline-block rounded-full bg-[#183a32] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#245447]"
            >
                Kembali ke Katalog Alat
            </a>
        </section>
    <?php else: ?>
        <article class="grid grid-cols-1 gap-8 overflow-hidden rounded-3xl border border-[#e7ebe4] bg-white p-6 shadow-sm md:grid-cols-2 md:p-10">

            <div class="flex items-center justify-center rounded-2xl bg-[#f7f8f4] p-6">
                <img
                    src="<?= $escape($alat->getGambar()) ?>"
                    alt="<?= $escape($alat->getNama()) ?>"
                    class="max-h-[380px] w-full rounded-xl object-contain"
                >
            </div>

            <div class="flex flex-col justify-center">
                <div class="mb-4 flex flex-wrap items-center gap-3">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[#e88b36]">
                        <?= $escape($alat->getKategori()) ?>
                    </span>

                    <span class="rounded-full px-3 py-1 text-xs font-bold <?= $escape($alat->getStatusBadgeClass()) ?>">
                        <?= $escape($alat->getStatusLabel()) ?>
                    </span>
                </div>

                <h1 class="mb-4 text-3xl font-extrabold text-[#183a32] md:text-4xl">
                    <?= $escape($alat->getNama()) ?>
                </h1>

                <p class="mb-7 text-base leading-7 text-[#65756c]">
                    <?= $escape($alat->getDeskripsi()) ?>
                </p>

                <div class="mb-8 grid grid-cols-2 gap-4 rounded-2xl border border-[#e7ebe4] bg-[#f7f8f4] p-5">
                    <div>
                        <p class="text-xs text-[#65756c]">Harga sewa</p>
                        <p class="mt-1 text-2xl font-extrabold text-[#183a32]">
                            <?= $escape($alat->getHargaFormatted()) ?>
                        </p>
                        <p class="text-xs text-[#65756c]">per hari</p>
                    </div>

                    <div>
                        <p class="text-xs text-[#65756c]">Stok tersedia</p>
                        <p class="mt-1 text-2xl font-extrabold text-[#183a32]">
                            <?= $alat->getStok() ?> unit
                        </p>
                        <p class="text-xs text-[#65756c]">ID Alat: #<?= $alat->getId() ?></p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a
                        href="index.php#katalog"
                        class="rounded-full border border-[#183a32] px-6 py-3 text-sm font-bold text-[#183a32] transition hover:bg-[#f7f8f4]"
                    >
                        ← Kembali
                    </a>

                    <?php if ($alat->isTersedia()): ?>
                        <a
                            href="index.php#kontak"
                            class="rounded-full bg-[#183a32] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#245447]"
                        >
                            Ajukan Sewa
                        </a>
                    <?php else: ?>
                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-full bg-gray-200 px-7 py-3 text-sm font-bold text-gray-500"
                        >
                            Stok Tidak Tersedia
                        </button>
                    <?php endif; ?>
                </div>
            </div>

        </article>
    <?php endif; ?>

</main>

<footer class="bg-[#102c25] px-5 py-7 text-center text-sm text-white">
    <p class="font-bold">
        &copy; <?= date('Y') ?> <?= $escape($namaWebsite) ?>.
    </p>
    <p class="mt-1 text-gray-300">
        Sewa alat bangunan untuk proyek yang lebih siap. (Arsitektur MVC - Week 7)
    </p>
</footer>

</body>
</html>
