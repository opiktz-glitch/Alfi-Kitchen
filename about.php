<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/seo_helpers.php';
require_once __DIR__ . '/includes/visit_tracker.php';

$pageTitle = 'Tentang Kami | Alfi Kitchen';
$pageDescription = 'Kenali Alfi Kitchen — Always Fresh. Sajian puding, dessert, salad buah, dan menu rumahan pilihan yang dipesan langsung melalui WhatsApp.';
$canonicalPath = 'about.php';

// Ambil gambar hero terbaru dari database (fallback ke hero.jpg)
$heroRow = $pdo->query("SELECT image FROM hero_images ORDER BY id DESC LIMIT 1")->fetch();
$heroFile = !empty($heroRow['image']) ? (string) $heroRow['image'] : 'assets/img/hero.jpg';
$heroImageUrl = 'thumb.php?file=' . urlencode($heroFile) . '&w=1200&q=75';
$preloadImage = $heroImageUrl;
$pageImage = $heroFile;

// Ambil kategori produk aktif dari database agar selalu sinkron dengan aplikasi
$categories = $pdo->query(
    "SELECT p.id, p.name, p.slug, COUNT(pi.id) AS item_count, MIN(CASE WHEN pi.price > 0 THEN pi.price END) AS min_price "
    . "FROM products p LEFT JOIN product_items pi ON pi.product_id = p.id "
    . "GROUP BY p.id ORDER BY p.id ASC"
)->fetchAll();

// Ambil nomor WhatsApp & alamat dari pengaturan
$aboutSettings = $pdo->query(
    "SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('whatsapp_number', 'footer_address')"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$waDigits = preg_replace('/\D+/', '', (string) ($aboutSettings['whatsapp_number'] ?? ''));
$aboutWaUrl = $waDigits !== '' ? whatsapp_url($waDigits, 'Halo Alfi Kitchen, saya ingin bertanya atau memesan menu Anda.') : 'index.php#menu';
$storeAddress = trim((string) ($aboutSettings['footer_address'] ?? ''));

record_site_visit($pdo, 'about', 'Tentang Kami');
include __DIR__ . '/views/header.php';
?>
<style>
  .about-nav {
    width: min(1120px, 88vw);
    margin: 0 auto;
    padding: 22px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 24px;
  }
  .about-brand {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--fg);
    text-decoration: none;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.35rem;
    font-weight: 700;
  }
  .about-brand img {
    width: 44px;
    height: 44px;
    border: 2px solid var(--line);
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }
  .about-nav-links {
    display: flex;
    align-items: center;
    gap: 24px;
    font-size: .94rem;
    font-weight: 600;
  }
  .about-nav-links a:not(.about-nav-cta) {
    position: relative;
    padding: 6px 2px;
    color: var(--fg);
    text-decoration: none;
  }
  .about-nav-links a:not(.about-nav-cta)::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 2px;
    height: 2px;
    border-radius: 2px;
    background: var(--accent);
    transform: scaleX(0);
    transform-origin: center;
    transition: transform 0.2s ease;
  }
  .about-nav-links a:not(.about-nav-cta):hover,
  .about-nav-links a:not(.about-nav-cta)[aria-current="page"] {
    color: var(--accent);
  }
  .about-nav-links a:not(.about-nav-cta):hover::after,
  .about-nav-links a:not(.about-nav-cta)[aria-current="page"]::after {
    transform: scaleX(1);
  }
  .about-nav-links a.about-nav-cta {
    padding: 9px 20px;
    border-radius: 999px;
    background: var(--accent);
    color: #fff;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(180, 80, 26, 0.18);
  }
  .about-nav-links a.about-nav-cta:hover {
    background: #9c4314;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(180, 80, 26, 0.28);
  }
  .about-nav-links a:focus-visible,
  .about-offering:focus-visible,
  .about-cta-actions a:focus-visible {
    outline: 3px solid var(--accent);
    outline-offset: 2px;
  }
  .about-hero {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: center;
    width: min(1120px, 92vw);
    min-height: min(60vh, 560px);
    min-height: min(60svh, 560px);
    margin: 0 auto;
    overflow: hidden;
    border-radius: 28px;
    background: #4a3728;
    box-shadow: 0 20px 48px rgba(59, 42, 30, 0.14);
  }
  .about-hero::after {
    position: absolute;
    z-index: -1;
    inset: 0;
    background: linear-gradient(95deg, rgba(38, 24, 15, .74) 0%, rgba(38, 24, 15, .44) 60%, rgba(38, 24, 15, .28) 100%);
    content: '';
  }
  .about-hero-image {
    position: absolute;
    z-index: -2;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 55%;
  }
  .about-hero-copy {
    width: min(700px, 100%);
    padding: clamp(32px, 7vw, 80px);
    color: #fff;
  }
  .about-slogan {
    margin: 0 0 14px;
    color: #ffe0bd;
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
    font-size: 1.25rem;
    font-weight: 600;
  }
  .about-hero h1 {
    max-width: 13ch;
    margin: 0 0 18px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(2.1rem, 4.5vw, 3.35rem);
    line-height: 1.08;
  }
  .about-hero-copy > p:last-child {
    max-width: 50ch;
    margin: 0;
    color: rgba(255, 255, 255, .92);
    font-size: 1.05rem;
    line-height: 1.7;
  }
  .about-content {
    width: min(1120px, 88vw);
    margin: 0 auto;
  }
  .about-story {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(240px, .8fr);
    gap: 48px;
    align-items: start;
    padding: 68px 0 60px;
  }
  .about-story h2,
  .about-menu h2 {
    margin: 0 0 16px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(1.65rem, 3vw, 2rem);
    line-height: 1.2;
    color: var(--fg);
  }
  .about-story p {
    max-width: 62ch;
    margin: 0;
    color: var(--muted);
    font-size: 1.02rem;
    line-height: 1.8;
  }
  .about-note {
    padding-left: 24px;
    border-left: 3px solid var(--accent);
  }
  .about-note strong {
    display: block;
    margin-bottom: 10px;
    color: var(--fg);
    font-size: 1.05rem;
  }
  .about-note-address {
    margin-top: 12px !important;
    font-size: .92rem !important;
    color: var(--fg) !important;
    font-weight: 600;
  }
  .about-menu {
    padding: 0 0 64px;
  }
  .about-menu-intro {
    margin: 0 0 24px;
    color: var(--muted);
    line-height: 1.7;
  }
  .about-offerings {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
  }
  .about-offering {
    display: block;
    padding: 24px 20px;
    text-decoration: none;
    color: inherit;
    border-bottom: 1px solid transparent;
    transition: background-color 0.2s ease;
  }
  .about-offering:hover {
    background: rgba(255, 255, 255, 0.65);
  }
  .about-offering h3 {
    margin: 0 0 8px;
    color: var(--fg);
    font-size: 1.12rem;
    font-weight: 700;
  }
  .about-offering p {
    margin: 0;
    color: var(--muted);
    font-size: .94rem;
    line-height: 1.6;
  }
  .about-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 28px 0 64px;
    border-top: 1px solid var(--line);
  }
  .about-cta p {
    margin: 0;
    color: var(--fg);
    font-weight: 600;
    font-size: 1.05rem;
  }
  .about-cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }
  .about-cta-primary,
  .about-cta-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    border-radius: 999px;
    font-weight: 700;
    font-size: .94rem;
    text-decoration: none;
  }
  .about-cta-primary {
    background: var(--accent);
    color: #fff;
  }
  .about-cta-primary:hover {
    background: #9c4314;
  }
  .about-cta-outline {
    background: transparent;
    color: var(--fg);
    border: 1.5px solid #d5c1a9;
  }
  .about-cta-outline:hover {
    border-color: var(--fg);
  }
  @media (max-width: 720px) {
    .about-nav { padding: 16px 0; }
    .about-nav-links { gap: 14px; font-size: .88rem; }
    .about-nav-links a.about-nav-cta { padding: 7px 14px; }
    .about-hero { width: 100%; min-height: 460px; min-height: 62svh; border-radius: 0; }
    .about-content { width: min(calc(100% - 40px), 560px); }
    .about-story { grid-template-columns: 1fr; gap: 28px; padding: 48px 0; }
    .about-offering { padding: 18px 0; border-bottom: 1px solid var(--line); }
    .about-offering:last-child { border-bottom: 0; }
    .about-menu { padding-bottom: 44px; }
    .about-cta { align-items: flex-start; flex-direction: column; padding-bottom: 44px; }
  }
</style>

<nav class="about-nav" aria-label="Navigasi halaman Tentang Kami">
  <a class="about-brand" href="index.php">
    <img src="<?= htmlspecialchars($logo_src, ENT_QUOTES, 'UTF-8') ?>" width="44" height="44" alt="">
    <span>Alfi Kitchen</span>
  </a>
  <div class="about-nav-links">
    <a href="index.php#menu">Menu</a>
    <a href="about.php" aria-current="page">Tentang</a>
    <a href="<?= htmlspecialchars($aboutWaUrl, ENT_QUOTES, 'UTF-8') ?>"<?= $waDigits !== '' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="about-nav-cta">Pesan</a>
  </div>
</nav>

<main>
  <section class="about-hero" aria-labelledby="about-title">
    <img class="about-hero-image" src="<?= htmlspecialchars($heroImageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Sajian buatan rumahan Alfi Kitchen">
    <div class="about-hero-copy">
      <p class="about-slogan">Always Fresh</p>
      <h1 id="about-title">Rasa rumahan untuk momen manis</h1>
      <p>Alfi Kitchen menyiapkan sajian manis dan segar buatan rumahan dari bahan pilihan, siap dipesan langsung untuk menemani hari dan acara spesial Anda.</p>
    </div>
  </section>

  <div class="about-content">
    <section class="about-story" aria-labelledby="about-story-title">
      <div>
        <h2 id="about-story-title">Dibuat untuk dinikmati bersama</h2>
        <p>Setiap menu diracik dengan perhatian pada rasa, tekstur, dan kesegaran bahan. Mulai dari camilan keluarga di rumah hingga hantaran untuk momen istimewa, Anda dapat memilih kategori dan varian lalu memesan langsung melalui WhatsApp.</p>
      </div>
      <aside class="about-note">
        <strong>Pemesanan praktis</strong>
        <p>Pilih kategori menu yang diinginkan, lihat daftar varian beserta harganya, lalu kirim pesanan langsung ke WhatsApp kami.</p>
        <?php if ($storeAddress !== ''): ?>
          <p class="about-note-address"><?= htmlspecialchars($storeAddress, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
      </aside>
    </section>

    <section class="about-menu" aria-labelledby="about-menu-title">
      <h2 id="about-menu-title">Pilihan dari Alfi Kitchen</h2>
      <p class="about-menu-intro">Klik kategori di bawah untuk melihat varian menu dan harga selengkapnya.</p>
      <?php if (empty($categories)): ?>
        <p class="about-menu-intro">Menu sedang disiapkan. Silakan kembali lagi nanti.</p>
      <?php else: ?>
        <div class="about-offerings">
          <?php foreach ($categories as $cat): ?>
            <?php
            $catSlug = ensure_product_slug($pdo, $cat);
            $itemCount = (int) ($cat['item_count'] ?? 0);
            $minPrice = (float) ($cat['min_price'] ?? 0);
            if ($itemCount > 0 && $minPrice > 0) {
                $catDesc = $itemCount . ' varian, mulai ' . format_rupiah($minPrice, 0);
            } elseif ($itemCount > 0) {
                $catDesc = $itemCount . ' varian pilihan';
            } else {
                $catDesc = 'Sajian buatan rumahan dari bahan pilihan.';
            }
            ?>
            <a class="about-offering" href="produk/<?= htmlspecialchars($catSlug, ENT_QUOTES, 'UTF-8') ?>">
              <h3><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($catDesc, ENT_QUOTES, 'UTF-8') ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="about-cta" aria-label="Jelajahi menu atau pesan">
      <p>Sudah menemukan sajian yang ingin dicoba?</p>
      <div class="about-cta-actions">
        <a href="<?= htmlspecialchars($aboutWaUrl, ENT_QUOTES, 'UTF-8') ?>"<?= $waDigits !== '' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="about-cta-primary">Pesan via WhatsApp</a>
        <a href="index.php#menu" class="about-cta-outline">Jelajahi Menu</a>
      </div>
    </section>
  </div>
</main>

<?php include __DIR__ . '/views/footer.php'; ?>
