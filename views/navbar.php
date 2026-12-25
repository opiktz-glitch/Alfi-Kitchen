<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/seo_helpers.php';

$navWaRaw = $waDigits ?? ($wa_footer_number ?? '');
if ($navWaRaw === '' && isset($pdo)) {
    try {
        $navWaStmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'whatsapp_number' LIMIT 1");
        $navWaStmt->execute();
        $navWaRaw = (string) ($navWaStmt->fetchColumn() ?: '');
    } catch (PDOException $e) {
        error_log('Navbar whatsapp_number query failed: ' . $e->getMessage());
    }
}
$navWaDigits = preg_replace('/\D+/', '', (string) $navWaRaw);
$navWaUrl = $navWaDigits !== ''
    ? whatsapp_url($navWaDigits, 'Halo Alfi Kitchen, saya ingin memesan produk Anda.')
    : 'index.php#menu';
?>
<nav class="site-nav" aria-label="Navigasi Utama">
  <a class="site-brand" href="index.php">
    <img src="<?= htmlspecialchars($logo_src ?? 'uploads/logo.png', ENT_QUOTES, 'UTF-8') ?>" width="44" height="44" alt="">
    <span>Alfi Kitchen</span>
  </a>
  <div class="site-nav-links">
    <a href="index.php#menu">Menu</a>
    <a href="about.php"<?= ($activePublicNav ?? '') === 'about' ? ' aria-current="page"' : '' ?>>Tentang</a>
    <a href="<?= htmlspecialchars($navWaUrl, ENT_QUOTES, 'UTF-8') ?>"<?= $navWaDigits !== '' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="site-nav-cta">Pesan</a>
  </div>
</nav>
