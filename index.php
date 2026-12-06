<?php
$activePage = 'beranda';
$pageTitle = 'Beranda — Kue Rumahan Depok';
$pageDesc = 'Azim Kue Rumahan di Depok. Menyediakan kue kering premium, bolu marmer lembut, lapis legit, fudgy brownies, dan snack box cantik untuk ibu-ibu di Depok.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/data/catalog.php';

$featuredProducts = array_values(array_filter($PRODUCTS, fn($p) => !empty($p['featured'])));
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-pill">✨ Spesial Dapur Rumahan Depok • Halal &amp; Fresh Setiap Hari</span>
            <h1>Kue Rumahan <span>Lembut &amp; Mewah</span> untuk Meja Keluarga Bunda</h1>
            <p class="hero-lead">
                Dari suguhan hangat sore hari, arisan ibu-ibu, hingga hantaran silaturahmi di Depok — semua dipanggang segar dari bahan mentega pilihan tanpa pengawet.
            </p>
            <div class="hero-actions">
                <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya ingin tanya menu & pesan kue.')) ?>"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-wa btn-lg">
                    💬 Pesan via WhatsApp (<?= e(WA_DISPLAY) ?>)
                </a>
                <a href="produk.php" class="btn btn-outline btn-lg">
                    Lihat Menu &amp; Harga
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong>100% Halal</strong>
                    <span>Bahan pilihan &amp; tanpa pengawet</span>
                </div>
                <div class="hero-stat">
                    <strong>Fresh Baked</strong>
                    <span>Dipanggang sesuai jadwal pesan</span>
                </div>
                <div class="hero-stat">
                    <strong>Area Depok</strong>
                    <span>Siap antar cepat ke rumah Bunda</span>
                </div>
            </div>
        </div>

        <div class="hero-media">
            <div class="hero-photo-frame">
                <img src="assets/img/products/lapis-legit.jpg"
                     alt="Lapis Legit dan kue rumahan mewah buatan Azim Kue Rumahan Depok">
            </div>
            <div class="hero-float-card">
                <strong>🌟 Best Seller Minggu Ini</strong>
                <span>Lapis Legit Mentega &amp; Bolu Marmer Jadul siap dipesan H-1 untuk acara keluarga.</span>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-head is-center">
            <span class="eyebrow">Kenapa Memilih Azim?</span>
            <h2>Kualitas Patisserie, Kehangatan Dapur Rumahan</h2>
            <p>Kami meracik setiap kue dengan standar kebersihan rumahan yang rapi sehingga Bunda tenang menyajikannya untuk orang tersayang.</p>
        </div>

        <div class="grid-4">
            <article class="feature-card">
                <div class="feature-icon">🧈</div>
                <h3>Mentega &amp; Bahan Premium</h3>
                <p>Rasa gurih wangi mentega asli, bukan margarin biasa, dengan takaran manis yang pas dan tidak bikin enek.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon">🧁</div>
                <h3>Aman Untuk Keluarga</h3>
                <p>Tanpa pengawet, tanpa pemanis buatan, dan tanpa pengembang berlebih. Cocok untuk anak-anak hingga lansia.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon">🎁</div>
                <h3>Siap Untuk Arisan &amp; Hampers</h3>
                <p>Kemasan kotak rapi dan elegan. Tersedia pilihan snack box, tampah kue basah, hingga hampers pita emas.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon">💬</div>
                <h3>Pesan Praktis Lewat WA</h3>
                <p>Tinggal chat ke <strong><?= e(WA_DISPLAY) ?></strong>, kami bantu hitungkan jumlah &amp; jadwal antar ke rumah Bunda.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Favorit Ibu-Ibu Depok</span>
            <h2>Menu Unggulan Azim Kue Rumahan</h2>
            <p>Pilihan kue yang paling sering dipesan untuk teman minum teh, arisan komplek, dan buah tangan keluarga.</p>
        </div>

        <div class="grid-4">
            <?php foreach ($featuredProducts as $product): ?>
                <article class="product-card">
                    <div class="product-thumb">
                        <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                        <span class="badge"><?= e($product['badge']) ?></span>
                    </div>
                    <div class="product-body">
                        <span class="product-cat"><?= e($product['cat_name']) ?></span>
                        <h3><?= e($product['name']) ?></h3>
                        <p class="product-desc"><?= e($product['desc']) ?></p>
                        <div class="product-meta">
                            <span class="product-price"><?= e(format_rupiah($product['price'])) ?></span>
                            <span class="product-unit"><?= e($product['unit']) ?></span>
                        </div>
                        <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya mau pesan *' . $product['name'] . '* (' . format_rupiah($product['price']) . ').')) ?>"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-wa btn-sm">
                            💬 Pesan via WhatsApp
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:2.5rem;">
            <a href="produk.php" class="btn btn-primary btn-lg">Lihat Semua 9+ Menu &amp; Harga →</a>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Hemat Untuk Acara</span>
            <h2>Paket Arisan, Pengajian &amp; Hantaran</h2>
            <p>Lebih hemat dan tidak perlu repot menyiapkan suguhan sendiri di dapur.</p>
        </div>

        <div class="grid-2">
            <?php foreach (array_slice($PACKAGES, 0, 2) as $pkg): ?>
                <article class="package-card <?= !empty($pkg['featured']) ? 'is-featured' : '' ?>">
                    <div class="package-img">
                        <img src="<?= e($pkg['image']) ?>" alt="<?= e($pkg['name']) ?>" loading="lazy">
                        <span class="badge badge-rose"><?= e($pkg['badge']) ?></span>
                    </div>
                    <div class="package-body">
                        <div>
                            <span class="product-cat"><?= e($pkg['subtitle']) ?></span>
                            <h3><?= e($pkg['name']) ?></h3>
                            <ul class="package-list">
                                <?php foreach (array_slice($pkg['items'], 0, 3) as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div>
                            <div class="price-row">
                                <span class="price-strike"><?= e(format_rupiah($pkg['normal_price'])) ?></span>
                                <span class="price-now"><?= e(format_rupiah($pkg['promo_price'])) ?></span>
                            </div>
                            <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya tertarik dengan *' . $pkg['name'] . '*.')) ?>"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-wa btn-sm">
                                💬 Pesan Paket Ini
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:2.25rem;">
            <a href="paket-promo.php" class="btn btn-outline">Lihat Semua Paket &amp; Promo Bulan Ini →</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head is-center">
            <span class="eyebrow">Kata Ibu-Ibu Pelanggan</span>
            <h2>Dipercaya Ratusan Keluarga di Depok</h2>
            <p>Cerita jujur para Bunda yang sudah memesan untuk acara keluarga, pengajian, dan arisan.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <article class="testimonial-card">
                    <div class="stars" aria-label="Rating 5 dari 5">★★★★★</div>
                    <blockquote>“<?= e($t['quote']) ?>”</blockquote>
                    <div class="testimonial-author">
                        <strong><?= e($t['name']) ?></strong>
                        <span><?= e($t['area']) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
