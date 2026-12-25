<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/seo_helpers.php';

$pageTitle = 'Syarat & Ketentuan Pemesanan | Alfi Kitchen';
$pageDescription = 'Informasi pemesanan Alfi Kitchen melalui WhatsApp, konfirmasi ketersediaan produk, dan ketentuan pengiriman pesanan.';
$canonicalPath = 'terms.php';

$termsSettings = $pdo->query(
    "SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('whatsapp_number', 'footer_email')"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$waDigits = preg_replace('/\D+/', '', (string) ($termsSettings['whatsapp_number'] ?? ''));
$termsWaUrl = $waDigits !== '' ? whatsapp_url($waDigits, 'Halo Alfi Kitchen, saya ingin bertanya mengenai syarat dan ketentuan pemesanan.') : '';
$contactEmail = trim((string) ($termsSettings['footer_email'] ?? ''));

include __DIR__ . '/views/header.php';
include __DIR__ . '/views/navbar.php';
?>

<style>
    .page-wrapper {
        max-width: 800px;
        margin: 28px auto 72px;
        padding: 0 20px;
    }
    .page-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(1.9rem, 4vw, 2.5rem);
        font-weight: 700;
        margin: 0 0 24px;
        color: var(--fg);
        text-align: center;
    }
    .content-box {
        background: #fff;
        padding: clamp(24px, 5vw, 40px);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(59, 42, 30, 0.05);
        border: 1px solid var(--line);
        line-height: 1.8;
        color: var(--fg);
    }
    .content-box h3 {
        color: var(--accent);
        margin: 28px 0 10px;
        font-size: 1.2rem;
    }
    .content-box p {
        color: var(--muted);
        margin: 0 0 14px;
    }
    .content-box ul {
        color: var(--muted);
        margin: 0 0 16px;
        padding-left: 20px;
    }
    .content-box li {
        margin-bottom: 8px;
    }
    .content-box a.inline-link {
        color: var(--accent);
        font-weight: 600;
        text-decoration: none;
    }
    .content-box a.inline-link:hover {
        text-decoration: underline;
    }
    .page-back-wrap {
        text-align: center;
        margin-top: 36px;
    }
    .page-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 26px;
        background: var(--accent);
        color: #fff;
        text-decoration: none;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 6px 16px rgba(180, 80, 26, 0.22);
    }
    .page-back-btn:hover {
        background: #9c4314;
        transform: translateY(-1px);
    }
    .page-back-btn:focus-visible {
        outline: 3px solid var(--accent);
        outline-offset: 2px;
    }
</style>

<main class="page-wrapper">
    <h1 class="page-title">Syarat &amp; Ketentuan Pemesanan</h1>

    <div class="content-box">
        <p><strong>Terakhir Diperbarui:</strong> 25 Desember 2026</p>

        <p>Situs <strong>Alfi Kitchen</strong> menampilkan katalog sajian rumahan seperti puding, dessert, salad buah, dan menu pilihan lainnya. Dengan menggunakan situs ini atau memesan melalui WhatsApp, Anda menyetujui ketentuan berikut.</p>

        <h3>1. Ketentuan Penggunaan</h3>
        <p>Gunakan situs ini untuk melihat informasi menu dan menghubungi Alfi Kitchen secara wajar. Pemesanan hanya diproses melalui WhatsApp; situs ini tidak menyediakan fitur keranjang belanja, checkout, maupun pembayaran online.</p>

        <h3>2. Informasi Produk</h3>
        <p>Foto, varian, dan deskripsi produk ditampilkan sebagai informasi katalog. Tampilan fisik produk buatan rumahan dapat sedikit berbeda dari foto ilustrasi. Jika Anda memiliki pertanyaan mengenai komposisi, ukuran, atau detail menu, silakan konfirmasikan melalui WhatsApp sebelum memesan.</p>

        <h3>3. Pemesanan dan Pengiriman</h3>
        <ul>
            <li>Kirim pilihan kategori, varian, dan jumlah pesanan melalui WhatsApp untuk konfirmasi ketersediaan serta total harga.</li>
            <li>Pemesanan <strong>puding</strong> dilakukan minimal tiga hari sebelum tanggal pengiriman (H-3). Untuk menu lainnya (seperti dessert, salad buah, atau sandwich), waktu pembuatan dan ketersediaan mengikuti konfirmasi melalui WhatsApp.</li>
            <li>Jenis buah atau isian tertentu dapat menyesuaikan ketersediaan bahan segar saat pesanan diproses.</li>
            <li>Pengiriman dilakukan ke alamat tujuan yang disepakati menggunakan kurir instan atau pengambilan langsung sesuai kesepakatan.</li>
            <li>Jangkauan area pengiriman, jadwal pengantaran, ongkos kirim, dan metode pembayaran dikonfirmasi terlebih dahulu melalui WhatsApp sebelum pesanan diproses.</li>
        </ul>

        <h3>4. Hak Kekayaan Intelektual</h3>
        <p>Seluruh konten yang terdapat di situs ini, termasuk teks, logo, ikon, tata letak, dan foto produk adalah milik <strong>Alfi Kitchen</strong> dan dilindungi oleh peraturan hak cipta yang berlaku.</p>

        <h3>5. Perubahan Informasi &amp; Ketentuan</h3>
        <p>Daftar menu, harga varian, dan Syarat &amp; Ketentuan ini dapat diperbarui sewaktu-waktu sesuai ketersediaan bahan atau kebijakan layanan. Harga dan kesepakatan yang berlaku adalah yang dikonfirmasi terakhir melalui WhatsApp. Tanggal pembaruan terbaru selalu tercantum di bagian atas halaman ini.</p>

        <h3>6. Hubungi Kami</h3>
        <p>
            Jika Anda memiliki pertanyaan mengenai syarat dan ketentuan pemesanan, silakan hubungi Alfi Kitchen melalui
            <?php if ($termsWaUrl !== ''): ?>
                <a href="<?= htmlspecialchars($termsWaUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="inline-link">WhatsApp resmi kami</a><?php if ($contactEmail !== ''): ?> atau email ke <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>" class="inline-link"><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></a><?php endif; ?>.
            <?php elseif ($contactEmail !== ''): ?>
                email <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>" class="inline-link"><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></a>.
            <?php else: ?>
                tautan WhatsApp yang tersedia di situs ini.
            <?php endif; ?>
        </p>

        <div class="page-back-wrap">
            <a href="index.php" class="page-back-btn">Kembali ke Beranda</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/views/footer.php'; ?>
