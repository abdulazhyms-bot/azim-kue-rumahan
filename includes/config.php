<?php
// Konfigurasi utama website Azim Kue Rumahan (Depok)

define('SITE_NAME', 'Azim Kue Rumahan');
define('SITE_TAGLINE', 'Kue Rumahan Hangat, Lembut & Mewah dari Depok');
define('WA_DISPLAY', '0858-8468-7803');
define('WA_RAW', '085884687803');
define('WA_INTL', '6285884687803');
define('SITE_EMAIL', 'halo@azimkuerumahan.id');
define('SITE_INSTAGRAM', '@azimkuerumahan.depok');
define('SITE_ADDRESS', 'Jl. Nusantara Raya No. 48, Kel. Beji, Kec. Beji, Kota Depok, Jawa Barat 16421');
define('SITE_AREA', 'Melayani Beji, Margonda, Kukusan, Pancoran Mas, Sukmajaya, Cinere, Sawangan & Jabodetabek');

$OPENING_HOURS = [
    ['hari' => 'Senin – Jumat', 'jam' => '07.00 – 20.00 WIB'],
    ['hari' => 'Sabtu',         'jam' => '07.00 – 21.00 WIB'],
    ['hari' => 'Minggu',        'jam' => '08.00 – 17.00 WIB'],
];

$NAV_ITEMS = [
    ['label' => 'Beranda',          'href' => 'index.php',        'id' => 'beranda'],
    ['label' => 'Produk & Harga',   'href' => 'produk.php',       'id' => 'produk'],
    ['label' => 'Paket & Promo',    'href' => 'paket-promo.php',  'id' => 'paket'],
    ['label' => 'Tentang Kami',     'href' => 'tentang-kami.php', 'id' => 'tentang'],
    ['label' => 'Cara Pesan & FAQ', 'href' => 'cara-pesan.php',   'id' => 'cara-pesan'],
    ['label' => 'Kontak',           'href' => 'kontak.php',       'id' => 'kontak'],
];

/**
 * Menghasilkan URL WhatsApp siap pakai dengan pesan otomatis.
 */
function wa_link(string $message = 'Halo Azim Kue Rumahan, saya mau tanya-tanya & pesan kue ya.'): string
{
    return 'https://wa.me/' . WA_INTL . '?text=' . rawurlencode($message);
}

/**
 * Format angka menjadi Rupiah yang rapi.
 */
function format_rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Escape output HTML dengan aman.
 */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
