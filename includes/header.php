<?php
require_once __DIR__ . '/config.php';
$activePage = $activePage ?? 'beranda';
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDesc = $pageDesc ?? 'Azim Kue Rumahan di Depok. Menyediakan kue kering premium, bolu lembut, fudgy brownies, kue basah tampah & snack box cantik untuk arisan, pengajian, dan keluarga.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDesc) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<div class="topbar">
    <div class="container topbar-inner">
        <span>🍰 Dapur Segar Depok • Halal, Tanpa Pengawet &amp; Dibuat Sesuai Pesanan</span>
        <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya ingin pesan kue atau tanya stok hari ini.')) ?>" target="_blank" rel="noopener" class="topbar-wa">
            WhatsApp: <?= e(WA_DISPLAY) ?>
        </a>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand" aria-label="Beranda Azim Kue Rumahan">
            <span class="brand-mark" aria-hidden="true">A</span>
            <span class="brand-text">
                <strong>Azim</strong>
                <small>Kue Rumahan Depok</small>
            </span>
        </a>

        <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navMenu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="site-nav" id="navMenu" aria-label="Menu Utama">
            <ul class="nav-list">
                <?php foreach ($NAV_ITEMS as $item): ?>
                    <li>
                        <a href="<?= e($item['href']) ?>" class="nav-link <?= $activePage === $item['id'] ? 'is-active' : '' ?>">
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya ingin memesan kue.')) ?>" target="_blank" rel="noopener" class="btn btn-wa nav-wa-btn">
                <span aria-hidden="true">💬</span> Pesan WA
            </a>
        </nav>
    </div>
</header>

<main>
