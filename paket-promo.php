<?php
$activePage = 'paket';
$pageTitle = 'Paket & Promo Spesial';
$pageDesc = 'Paket hemat arisan, snack box pengajian, hampers kue kering mewah, dan promo spesial bulan ini dari Azim Kue Rumahan Depok.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/data/catalog.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Hemat &amp; Praktis untuk Acara</span>
        <h1>Paket &amp; Promo Spesial</h1>
        <p>Dirancang khusus untuk kebutuhan arisan ibu-ibu, pengajian, syukuran rumah, hingga hantaran keluarga di Depok dengan harga lebih hemat.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Promo Bulan Ini</span>
            <h2>Penawaran Menarik Untuk Bunda</h2>
            <p>Klaim promo langsung saat menghubungi kami di WhatsApp <?= e(WA_DISPLAY) ?>.</p>
        </div>

        <div class="promo-banner">
            <?php foreach ($PROMOS as $promo): ?>
                <article class="promo-chip">
                    <span><?= e($promo['tag']) ?></span>
                    <h3><?= e($promo['title']) ?></h3>
                    <p><?= e($promo['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="section-head">
            <span class="eyebrow">Pilihan Paket Favorit</span>
            <h2>Paket Acara &amp; Hantaran Siap Saji</h2>
            <p>Isian paket dapat disesuaikan dengan selera dan anggaran acara Bunda.</p>
        </div>

        <div style="display:grid;gap:2rem;">
            <?php foreach ($PACKAGES as $pkg): ?>
                <article class="package-card <?= !empty($pkg['featured']) ? 'is-featured' : '' ?>">
                    <div class="package-img">
                        <img src="<?= e($pkg['image']) ?>" alt="<?= e($pkg['name']) ?>" loading="lazy">
                        <span class="badge <?= !empty($pkg['featured']) ? 'badge-rose' : '' ?>"><?= e($pkg['badge']) ?></span>
                    </div>
                    <div class="package-body">
                        <div>
                            <span class="product-cat"><?= e($pkg['subtitle']) ?></span>
                            <h3><?= e($pkg['name']) ?></h3>
                            <p style="color:var(--muted);font-size:0.94rem;"><?= e($pkg['desc']) ?></p>
                            <ul class="package-list">
                                <?php foreach ($pkg['items'] as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div>
                            <div class="price-row">
                                <span class="price-strike"><?= e(format_rupiah($pkg['normal_price'])) ?></span>
                                <span class="price-now"><?= e(format_rupiah($pkg['promo_price'])) ?></span>
                            </div>
                            <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya tertarik pesan *' . $pkg['name'] . '* (' . format_rupiah($pkg['promo_price']) . '). Mohon info jadwalnya ya.')) ?>"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-wa">
                                💬 Pesan Paket Ini via WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
