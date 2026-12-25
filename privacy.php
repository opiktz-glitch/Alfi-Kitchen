<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/seo_helpers.php';

$pageTitle = 'Kebijakan Privasi | Alfi Kitchen';
$pageDescription = 'Pelajari bagaimana Alfi Kitchen menjaga privasi pengunjung situs katalog serta informasi yang Anda kirimkan saat memesan melalui WhatsApp.';
$canonicalPath = 'privacy.php';

$privacySettings = $pdo->query(
    "SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('whatsapp_number', 'footer_email')"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$waDigits = preg_replace('/\D+/', '', (string) ($privacySettings['whatsapp_number'] ?? ''));
$privacyWaUrl = $waDigits !== '' ? whatsapp_url($waDigits, 'Halo Alfi Kitchen, saya ingin bertanya mengenai kebijakan privasi.') : '';
$contactEmail = trim((string) ($privacySettings['footer_email'] ?? ''));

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
    <h1 class="page-title">Kebijakan Privasi</h1>

    <div class="content-box">
        <p><strong>Terakhir Diperbarui:</strong> 25 Desember 2026</p>

        <p><strong>Alfi Kitchen</strong> menggunakan situs ini sebagai katalog produk puding, dessert, salad buah, dan sajian rumahan lainnya. Situs ini tidak menyediakan formulir checkout, keranjang belanja, maupun pembayaran online; pemesanan dilakukan langsung melalui WhatsApp.</p>

        <h3>1. Informasi yang Kami Kumpulkan</h3>
        <p><strong>Saat menjelajahi situs:</strong> Kami mencatat statistik kunjungan halaman secara agregat (jumlah tayangan dan perkiraan pengunjung unik harian) menggunakan kode hash harian yang bersifat anonim. Kami <strong>tidak menyimpan alamat IP mentah pengunjung</strong>, tidak menyimpan data akun pengunjung, dan tidak menggunakan cookie pelacakan iklan.</p>
        <p><strong>Saat memesan melalui WhatsApp:</strong> Anda secara sukarela dapat memberikan informasi yang diperlukan untuk memproses pesanan, seperti:</p>
        <ul>
            <li>Nama dan nomor kontak WhatsApp Anda.</li>
            <li>Pilihan produk, jumlah pesanan, serta catatan khusus pesanan.</li>
            <li>Alamat tujuan pengiriman atau kesepakatan pengambilan pesanan.</li>
        </ul>

        <h3>2. Bagaimana Informasi Digunakan</h3>
        <p>Informasi yang Anda sampaikan digunakan semata-mata untuk:</p>
        <ul>
            <li>Menjawab pertanyaan dan mengonfirmasi detail serta ketersediaan menu.</li>
            <li>Menyepakati harga, jadwal pembuatan, biaya, dan metode pengiriman pesanan.</li>
            <li>Mengantarkan pesanan ke alamat tujuan yang telah disepakati.</li>
        </ul>

        <h3>3. Layanan Pihak Ketiga (WhatsApp &amp; Google Maps)</h3>
        <p>Komunikasi pemesanan berlangsung melalui WhatsApp dan tautan lokasi mengarah ke Google Maps, yang masing-masing dikelola oleh pihak ketiga. Pengelolaan data pada layanan tersebut mengikuti kebijakan privasi masing-masing penyedia layanan. Hindari mengirimkan informasi pribadi yang tidak diperlukan untuk keperluan pesanan Anda.</p>

        <h3>4. Penyimpanan &amp; Keamanan</h3>
        <p>Situs ini tidak menyimpan data kartu pembayaran maupun riwayat transaksi pribadi pelanggan. Data statistik kunjungan di situs hanya disimpan dalam bentuk rekap harian anonim untuk mengevaluasi minat menu dan menjaga kualitas layanan.</p>

        <h3>5. Perubahan Kebijakan</h3>
        <p>Kebijakan Privasi ini dapat diperbarui sewaktu-waktu apabila ada perubahan pada cara kerja situs atau layanan pemesanan. Tanggal pembaruan terbaru selalu tercantum di bagian atas halaman ini.</p>

        <h3>6. Hubungi Kami</h3>
        <p>
            Jika Anda memiliki pertanyaan mengenai kebijakan privasi atau penggunaan informasi pesanan, silakan hubungi Alfi Kitchen melalui
            <?php if ($privacyWaUrl !== ''): ?>
                <a href="<?= htmlspecialchars($privacyWaUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="inline-link">WhatsApp resmi kami</a><?php if ($contactEmail !== ''): ?> atau email ke <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>" class="inline-link"><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></a><?php endif; ?>.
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
