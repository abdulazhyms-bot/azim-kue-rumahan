</main>

<section class="cta-strip">
    <div class="container cta-strip-inner">
        <div>
            <span class="eyebrow">Pesan Mudah Lewat WhatsApp</span>
            <h2>Ada Acara Arisan, Pengajian, atau Kangen Kue Hangat?</h2>
            <p>Langsung chat Azim di WhatsApp. Kami bantu pilihkan menu &amp; paket yang pas untuk tamu dan keluarga Bunda di Depok.</p>
        </div>
        <div class="cta-strip-actions">
            <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya mau konsultasi & pesan kue untuk acara.')) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-lg">
                💬 Chat WhatsApp (<?= e(WA_DISPLAY) ?>)
            </a>
            <a href="produk.php" class="btn btn-outline-light btn-lg">Lihat Semua Menu</a>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="index.php" class="brand brand-light">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span class="brand-text">
                    <strong>Azim</strong>
                    <small>Kue Rumahan Depok</small>
                </span>
            </a>
            <p class="footer-desc">
                Dapur kue rumahan di Depok dengan cita rasa klasik yang lembut, bahan premium halal, dan tampilan rapi menawan untuk meja keluarga maupun hantaran spesial.
            </p>
            <div class="footer-badges">
                <span>100% Halal</span>
                <span>Fresh Baked</span>
                <span>Tanpa Pengawet</span>
            </div>
        </div>

        <div>
            <h3>Menu Halaman</h3>
            <ul class="footer-links">
                <?php foreach ($NAV_ITEMS as $item): ?>
                    <li><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <h3>Jam Buka Dapur</h3>
            <ul class="footer-hours">
                <?php foreach ($OPENING_HOURS as $row): ?>
                    <li>
                        <span><?= e($row['hari']) ?></span>
                        <strong><?= e($row['jam']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="footer-note">Pemesanan via WhatsApp tetap dilayani setiap hari.</p>
        </div>

        <div>
            <h3>Kontak &amp; Lokasi</h3>
            <ul class="footer-contact">
                <li>📍 <?= e(SITE_ADDRESS) ?></li>
                <li>📱 <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp: <?= e(WA_DISPLAY) ?></a></li>
                <li>✉️ <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                <li>📸 Instagram: <?= e(SITE_INSTAGRAM) ?></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> — Depok. Dibuat dengan sepenuh hati untuk keluarga Anda.</p>
            <a href="<?= e(wa_link('Halo Azim Kue Rumahan, saya mau pesan kue.')) ?>" target="_blank" rel="noopener">Pesan Cepat via WhatsApp →</a>
        </div>
    </div>
</footer>

<a href="<?= e(wa_link('Halo Azim Kue Rumahan Depok, saya ingin bertanya & memesan kue.')) ?>"
   target="_blank"
   rel="noopener"
   class="floating-wa"
   aria-label="Chat WhatsApp Azim Kue Rumahan di 085884687803">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.77 14.07c-.24.68-1.4 1.3-1.94 1.38-.49.07-1.12.1-1.81-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.2-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.58-.36.77-.36h.55c.18 0 .42-.07.66.5.24.58.83 2.01.9 2.16.07.15.12.32.02.52-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.6.17.29.77 1.27 1.65 2.06 1.14 1.01 2.1 1.33 2.4 1.48.29.15.46.12.63-.07.17-.2.73-.85.93-1.14.19-.29.39-.24.66-.14.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
    </svg>
    <span class="floating-wa-label">Pesan via WA</span>
</a>

<script src="assets/js/main.js?v=2"></script>
</body>
</html>
