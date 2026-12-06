<?php
$activePage = 'kontak';
$pageTitle = 'Kontak & Lokasi Depok';
$pageDesc = 'Alamat dapur Azim Kue Rumahan di Beji, Depok, jam buka, nomor WhatsApp 0858-8468-7803, dan peta lokasi Google Maps.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Hubungi Dapur Kami</span>
        <h1>Kontak &amp; Lokasi Depok</h1>
        <p>Silakan chat WhatsApp untuk pesan cepat, konsultasi menu arisan, atau kunjungi dapur kami di Beji, Kota Depok untuk ambil pesanan.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="info-card">
                <span class="eyebrow">Informasi Dapur</span>
                <h2 style="font-family:var(--font-serif);font-size:1.75rem;margin-bottom:0.5rem;">Azim Kue Rumahan</h2>
                <p style="color:var(--muted);">Ramah melayani ibu-ibu rumahan, acara keluarga, arisan RT, dan pengajian di seluruh Depok.</p>

                <ul class="info-list">
                    <li>
                        <strong>Alamat Dapur &amp; Pengambilan</strong>
                        <span><?= e(SITE_ADDRESS) ?></span>
                    </li>
                    <li>
                        <strong>WhatsApp Pemesanan (Fast Response)</strong>
                        <a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya ingin memesan kue.')) ?>" target="_blank" rel="noopener" style="font-weight:700;color:var(--wa-dark);font-size:1.1rem;">
                            <?= e(WA_DISPLAY) ?> (Klik untuk Chat WA)
                        </a>
                    </li>
                    <li>
                        <strong>Email &amp; Instagram</strong>
                        <span><?= e(SITE_EMAIL) ?> &bull; <?= e(SITE_INSTAGRAM) ?></span>
                    </li>
                    <li>
                        <strong>Area Layanan Pengiriman</strong>
                        <span><?= e(SITE_AREA) ?></span>
                    </li>
                </ul>

                <h3 style="font-family:var(--font-serif);font-size:1.25rem;margin-top:1.5rem;">Jam Buka Dapur</h3>
                <table class="hours-table">
                    <tbody>
                        <?php foreach ($OPENING_HOURS as $row): ?>
                            <tr>
                                <td><?= e($row['hari']) ?></td>
                                <td><?= e($row['jam']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1.75rem;">
                    <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya mau pesan kue sekarang.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">
                        💬 Chat WhatsApp Sekarang
                    </a>
                    <a href="https://maps.google.com/?q=Beji,Kota+Depok,Jawa+Barat" target="_blank" rel="noopener" class="btn btn-outline">
                        📍 Buka di Google Maps
                    </a>
                </div>
            </div>

            <div class="form-card">
                <span class="eyebrow">Kirim Pesan Cepat</span>
                <h2 style="font-family:var(--font-serif);font-size:1.75rem;margin-bottom:0.5rem;">Tulis Rencana Pesanan Bunda</h2>
                <p style="color:var(--muted);margin-bottom:1.5rem;">Isi formulir singkat ini, lalu pesan akan langsung tersusun rapi ke WhatsApp kami.</p>

                <form id="waContactForm" novalidate>
                    <div class="form-group">
                        <label for="cfNama">Nama Bunda / Ibu *</label>
                        <input type="text" id="cfNama" name="nama" placeholder="Contoh: Ibu Ratna" required>
                    </div>
                    <div class="form-group">
                        <label for="cfArea">Kecamatan / Alamat di Depok</label>
                        <input type="text" id="cfArea" name="area" placeholder="Contoh: Margonda / Beji / Cinere">
                    </div>
                    <div class="form-group">
                        <label for="cfTanggal">Rencana Tanggal Kirim / Acara</label>
                        <input type="date" id="cfTanggal" name="tanggal">
                    </div>
                    <div class="form-group">
                        <label for="cfPesan">Menu yang Diinginkan / Pertanyaan *</label>
                        <textarea id="cfPesan" name="pesan" rows="4" placeholder="Contoh: Mau pesan 25 snack box arisan &amp; 1 loyang Bolu Marmer untuk hari Sabtu pagi..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-wa btn-lg" style="width:100%;">
                        💬 Lanjutkan Kirim ke WhatsApp (<?= e(WA_DISPLAY) ?>)
                    </button>
                    <div id="cfFeedback" class="form-feedback" hidden></div>
                </form>
            </div>
        </div>

        <div class="map-wrapper">
            <iframe
                title="Peta Lokasi Azim Kue Rumahan di Beji, Kota Depok"
                src="https://www.google.com/maps?q=Kecamatan+Beji,+Kota+Depok,+Jawa+Barat&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
