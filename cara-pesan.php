<?php
$activePage = 'cara-pesan';
$pageTitle = 'Cara Pesan & Tanya Jawab';
$pageDesc = 'Panduan mudah cara memesan kue rumahan di Azim Kue Rumahan Depok via WhatsApp, jadwal pre-order, pembayaran, dan tanya jawab lengkap.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/data/catalog.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Mudah, Cepat &amp; Ramah</span>
        <h1>Cara Pesan &amp; Tanya Jawab</h1>
        <p>Tidak perlu ribet daftar akun. Bunda cukup pilih kue favorit, lalu kirim pesan ke WhatsApp kami untuk konfirmasi jadwal antar.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head is-center">
            <span class="eyebrow">4 Langkah Praktis</span>
            <h2>Alur Pemesanan di Azim Kue Rumahan</h2>
            <p>Semua kue kami panggang segar berdasarkan pesanan agar tetap lembut saat tiba di rumah Bunda.</p>
        </div>

        <div class="steps-grid">
            <article class="step-card">
                <div class="step-num">1</div>
                <h3>Pilih Menu atau Paket</h3>
                <p>Lihat daftar kue di halaman <a href="produk.php" style="text-decoration:underline;font-weight:600;">Produk &amp; Harga</a> atau <a href="paket-promo.php" style="text-decoration:underline;font-weight:600;">Paket &amp; Promo</a>.</p>
            </article>
            <article class="step-card">
                <div class="step-num">2</div>
                <h3>Chat WhatsApp Azim</h3>
                <p>Klik tombol WhatsApp atau hubungi <strong><?= e(WA_DISPLAY) ?></strong>, sebutkan menu, jumlah, tanggal acara, dan alamat Depok.</p>
            </article>
            <article class="step-card">
                <div class="step-num">3</div>
                <h3>Konfirmasi &amp; DP 50%</h3>
                <p>Kami cek jadwal dapur lalu kirim total rincian. Pesanan masuk antrean setelah DP 50% via Transfer Bank atau QRIS.</p>
            </article>
            <article class="step-card">
                <div class="step-num">4</div>
                <h3>Kue Fresh Diantar</h3>
                <p>Kue dipanggang di hari pengiriman dan diantar kurir instan area Depok atau bisa diambil langsung di dapur kami.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="grid-3">
            <div class="feature-card">
                <div class="feature-icon">🗓️</div>
                <h3>Jadwal Pre-Order (PO)</h3>
                <p>Kue satuan &amp; bolu minimal <strong>H-1</strong>. Paket Snack Box arisan/pengajian minimal <strong>H-2 s.d. H-3</strong>. Untuk stok siap kirim hari ini, silakan tanya langsung via WhatsApp.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <h3>Metode Pembayaran</h3>
                <p>Menerima transfer bank (BCA / Mandiri), QRIS semua e-wallet, serta pelunasan tunai saat ambil sendiri di dapur Beji, Depok.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛵</div>
                <h3>Pengiriman Depok &amp; Sekitar</h3>
                <p>Pengiriman aman menggunakan kurir khusus / ojek instan agar kue tidak terguncang. <?= e(SITE_AREA) ?>.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head is-center">
            <span class="eyebrow">Pertanyaan Umum Ibu-Ibu</span>
            <h2>Tanya Jawab (FAQ)</h2>
            <p>Masih ada yang ingin ditanyakan? Klik pertanyaan di bawah atau langsung chat WhatsApp kami ya, Bunda.</p>
        </div>

        <div class="faq-list">
            <?php foreach ($FAQS as $index => $faq): ?>
                <div class="faq-item <?= $index === 0 ? 'is-open' : '' ?>">
                    <button class="faq-trigger" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                        <span><?= e($faq['q']) ?></span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-panel">
                        <p><?= e($faq['a']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:2.5rem;">
            <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya punya pertanyaan seputar pemesanan kue.')) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-lg">
                💬 Tanya Langsung via WhatsApp (<?= e(WA_DISPLAY) ?>)
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
