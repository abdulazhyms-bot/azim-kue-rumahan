<?php
$activePage = 'produk';
$pageTitle = 'Produk & Harga';
$pageDesc = 'Daftar menu kue rumahan lengkap beserta harga dari Azim Kue Rumahan Depok: Lapis Legit, Bolu Marmer, Fudgy Brownies, Kastengel, Kue Basah & Snack Box.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/data/catalog.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Katalog Dapur Depok</span>
        <h1>Produk &amp; Daftar Harga</h1>
        <p>Pilih kue favorit keluarga atau tambahkan beberapa menu ke daftar pesanan untuk langsung dikirim ke WhatsApp kami.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <div class="filter-pills" role="group" aria-label="Filter kategori produk">
                <?php foreach ($CATEGORIES as $slug => $label): ?>
                    <button type="button"
                            class="filter-pill <?= $slug === 'semua' ? 'is-active' : '' ?>"
                            data-filter="<?= e($slug) ?>">
                        <?= e($label) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="search-box">
                <input type="search" id="productSearch" placeholder="Cari kue... (misal: bolu, brownies, keju)" aria-label="Cari produk kue">
            </div>
        </div>

        <div class="grid-3" id="productGrid">
            <?php foreach ($PRODUCTS as $product): ?>
                <article class="product-card"
                         data-category="<?= e($product['category']) ?>"
                         data-search="<?= e($product['name'] . ' ' . $product['cat_name'] . ' ' . $product['desc']) ?>">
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
                        <div class="product-actions">
                            <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya mau pesan *' . $product['name'] . '* (' . format_rupiah($product['price']) . ' / ' . $product['unit'] . '). Apakah tersedia?')) ?>"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-wa btn-sm">
                                💬 Pesan WA
                            </a>
                            <button type="button"
                                    class="btn btn-soft btn-sm btn-add-order"
                                    data-id="<?= e($product['id']) ?>"
                                    data-name="<?= e($product['name']) ?>"
                                    data-price="<?= (int) $product['price'] ?>"
                                    data-label="+ Tambah">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty-state" id="productEmpty" hidden>
            <p>Maaf Bunda, kue dengan kata kunci tersebut belum ditemukan. Coba hapus kata pencarian atau pilih <strong>Semua Menu</strong> ya.</p>
        </div>
    </div>
</section>

<div class="quick-order-bar" id="quickOrderBar" aria-live="polite">
    <div class="quick-order-info">
        <strong><span id="orderCount">0 item dipilih</span> &bull; Perkiraan Total: <span id="orderTotal">Rp 0</span></strong>
        <p id="orderSummaryList"></p>
    </div>
    <div class="quick-order-actions">
        <button type="button" class="btn btn-outline-light btn-sm" id="resetOrderBtn">Hapus</button>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm" id="sendOrderWa">
            💬 Kirim Daftar ke WA
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
