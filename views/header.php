<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php if (!empty($preloadImage)): ?>
<link rel="preload" as="image" href="<?= htmlspecialchars($preloadImage, ENT_QUOTES, 'UTF-8') ?>" fetchpriority="high"<?php if (!empty($preloadImageSrcset)): ?> imagesrcset="<?= htmlspecialchars($preloadImageSrcset, ENT_QUOTES, 'UTF-8') ?>" imagesizes="<?= htmlspecialchars($preloadImageSizes ?? '100vw', ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>>
<?php endif; ?>
<meta name="theme-color" content="#fbf1e3">
<title><?= htmlspecialchars($pageTitle ?? 'Alfi Kitchen — Landing Page', ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Puding, dessert, dan salad buah buatan rumahan dari Alfi Kitchen. Pesan langsung melalui WhatsApp.', ENT_QUOTES, 'UTF-8') ?>">
<?php
require_once dirname(__DIR__) . '/includes/seo_helpers.php';

// Nilai SEO bisa di-override per halaman sebelum include 'header.php':
// $canonicalPath (mis. 'product.php?id=3'), $pageImage (path/URL gambar), $ogType, $noindex
$seoTitle = $pageTitle ?? 'Alfi Kitchen — Landing Page';
$seoDescription = $pageDescription ?? 'Puding, dessert, dan salad buah buatan rumahan dari Alfi Kitchen. Pesan langsung melalui WhatsApp.';
$seoCanonical = site_url($canonicalPath ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
if (($canonicalPath ?? null) === null && basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php') {
    $seoCanonical = site_url('');
}
$seoImage = $pageImage ?? (file_exists(dirname(__DIR__) . '/uploads/logo.png') ? 'uploads/logo.png' : 'assets/img/hero.jpg');
if (!preg_match('#^https?://#i', $seoImage)) {
    $seoImage = site_url($seoImage);
}
// Dimensi + alt gambar share (WA/FB/Twitter butuh ini agar preview tidak pecah/kepotong)
$seoImageWidth = null;
$seoImageHeight = null;
$seoImageAlt = $seoTitle;
// Petakan URL gambar ke file lokal: buang base URL situs, sisanya path relatif dari root project
$__seoBase = rtrim(site_base_url(), '/');
$__seoImg = strtok($seoImage, '?#');
if (strpos($__seoImg, $__seoBase . '/') === 0) {
    $__seoRel = substr($__seoImg, strlen($__seoBase) + 1);
} else {
    $__seoRel = ltrim(preg_replace('#^https?://[^/]+/#', '', $__seoImg), '/');
    // Buang prefix subfolder instalasi (mis. Alfi_Kitchen/) bila ada
    $__seoBasePath = trim(parse_url($__seoBase, PHP_URL_PATH) ?? '', '/');
    if ($__seoBasePath !== '' && strpos($__seoRel, $__seoBasePath . '/') === 0) {
        $__seoRel = substr($__seoRel, strlen($__seoBasePath) + 1);
    }
}
$__seoFile = dirname(__DIR__) . '/' . $__seoRel;
if (is_file($__seoFile)) {
    $__seoSize = @getimagesize($__seoFile);
    if (is_array($__seoSize)) {
        $seoImageWidth = (int) $__seoSize[0];
        $seoImageHeight = (int) $__seoSize[1];
    }
}
unset($__seoBase, $__seoImg, $__seoRel, $__seoBasePath, $__seoFile, $__seoSize);
$seoType = $ogType ?? 'website';
?>
<base href="<?= htmlspecialchars(site_url(''), ENT_QUOTES, 'UTF-8') ?>">
<?php if (!empty($pageStylesheet)): ?>
<?php
$__sheetFile = dirname(__DIR__) . '/' . ltrim($pageStylesheet, '/');
$__sheetHref = is_file($__sheetFile) ? $pageStylesheet . '?v=' . filemtime($__sheetFile) : $pageStylesheet;
?>
<link rel="stylesheet" href="<?= htmlspecialchars($__sheetHref, ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>
<link rel="canonical" href="<?= htmlspecialchars($seoCanonical, ENT_QUOTES, 'UTF-8') ?>">
<?php if (!empty($noindex)): ?>
<meta name="robots" content="noindex, nofollow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<?php endif; ?>
<meta property="og:site_name" content="Alfi Kitchen">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="<?= htmlspecialchars($seoType, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($seoDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($seoCanonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="<?= htmlspecialchars($seoImage, ENT_QUOTES, 'UTF-8') ?>">
<?php if (!empty($seoImageWidth) && !empty($seoImageHeight)): ?>
<meta property="og:image:width" content="<?= (int) $seoImageWidth ?>">
<meta property="og:image:height" content="<?= (int) $seoImageHeight ?>">
<?php endif; ?>
<meta property="og:image:alt" content="<?= htmlspecialchars($seoImageAlt, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($seoDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($seoImage, ENT_QUOTES, 'UTF-8') ?>">
<?php if (!empty($jsonLd)): ?>
<script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
<link rel="icon" href="favicon.ico" sizes="16x16 32x32 48x48">
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<link rel="manifest" href="manifest.webmanifest">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Alfi Kitchen">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap"></noscript>
<style>
  :root{
    --bg:#fbf1e3; --fg:#3b2a1e; --muted:#5e4129; --accent:#b4501a; --card:#ffffff; --line:#eedec9;
    box-sizing:border-box; padding-top:env(safe-area-inset-top,0px); padding-bottom:env(safe-area-inset-bottom,0px);
  }
  *{box-sizing:border-box;}
  a, button, .home-product-card{transition:color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;}
  @media (prefers-reduced-motion: reduce){
    *, *::before, *::after{animation-duration:0.01ms !important; animation-iteration-count:1 !important; transition-duration:0.01ms !important; scroll-behavior:auto !important;}
  }
  html{scroll-padding-top:env(safe-area-inset-top,0px);}
  body{margin:0; background:var(--bg); color:var(--fg); font-family:'Inter', sans-serif; overflow-x:hidden;}

  header{
    position:absolute; top:16px; left:0; width:100%; z-index:10;
    display:none; /* Disembunyikan atas permintaan */
    align-items:center; justify-content: center;
    padding:16px 8vw; background:transparent; border-bottom:none;
  }
  /* Fix logo terpotong dan sesuaikan ukuran (2x lipat) */
  .logo-img{width:112px; height:112px; border-radius:50%; display:block; object-fit:cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 2px solid var(--accent); padding: 2px;}
  .logo{font-weight:600; font-size:1.2rem; color:var(--fg); font-family: 'Playfair Display', serif; font-style: italic; text-align: center;}
  .logo-container:hover .logo-img{transform: scale(1.1) rotate(5deg); box-shadow: 0 6px 14px rgba(232, 147, 90, 0.4);}
  .logo-container:hover .logo{color: var(--accent);}

  /* Shared Public Navbar (dipakai di product, about, privacy, terms, 404) */
  .site-nav {
    width: min(1120px, 88vw);
    margin: 0 auto;
    padding: 22px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 24px;
  }
  .site-brand {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--fg);
    text-decoration: none;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.35rem;
    font-weight: 700;
  }
  .site-brand img {
    width: 44px;
    height: 44px;
    border: 2px solid var(--line);
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }
  .site-nav-links {
    display: flex;
    align-items: center;
    gap: 24px;
    font-size: .94rem;
    font-weight: 600;
  }
  .site-nav-links a:not(.site-nav-cta) {
    position: relative;
    padding: 6px 2px;
    color: var(--fg);
    text-decoration: none;
  }
  .site-nav-links a:not(.site-nav-cta)::after {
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
  .site-nav-links a:not(.site-nav-cta):hover,
  .site-nav-links a:not(.site-nav-cta)[aria-current="page"] {
    color: var(--accent);
  }
  .site-nav-links a:not(.site-nav-cta):hover::after,
  .site-nav-links a:not(.site-nav-cta)[aria-current="page"]::after {
    transform: scaleX(1);
  }
  .site-nav-links a.site-nav-cta {
    padding: 9px 20px;
    border-radius: 999px;
    background: var(--accent);
    color: #fff;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(180, 80, 26, 0.18);
  }
  .site-nav-links a.site-nav-cta:hover {
    background: #9c4314;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(180, 80, 26, 0.28);
  }
  .site-nav-links a:focus-visible {
    outline: 3px solid var(--accent);
    outline-offset: 2px;
    border-radius: 999px;
  }
  @media (max-width: 720px) {
    .site-nav { padding: 16px 0; }
    .site-nav-links { gap: 14px; font-size: .88rem; }
    .site-nav-links a.site-nav-cta { padding: 7px 14px; }
  }

  /* Floating Logo di atas Slider */
  .floating-logo {
    position: absolute;
    top: 20px;
    left: 24px;
    z-index: 20;
    width: 75px; 
    height: 75px;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    border: 2px solid rgba(255,255,255,0.8);
    display: block;
    background: #fff;
  }
  .floating-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .floating-logo:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(232, 147, 90, 0.4);
    border-color: var(--accent);
  }
  
  /* Hero section */
  .hero{
    position: relative;
    display:block; /* Swiper butuh display default / block */
    width: calc(100% - 12vw) !important;
    height: min(50vh, 560px);
    margin: 32px auto 0 !important; /* Tambahkan sedikit margin atas agar tidak mentok tepi layar */
    border-radius: 24px;
    overflow: hidden;
    /* Hilangkan padding yang sebelumnya untuk konten teks */
  }
  
  /* Swiper Slide Container */
  .swiper-slide {
    background-color: var(--card);
  }

  /* Custom Pagination Bullets untuk Swiper */
  .swiper-pagination-bullet {
    background: #fff;
    opacity: 0.6;
  }
  .swiper-pagination-bullet-active {
    background: var(--accent);
    opacity: 1;
  }

  .stars{color:var(--accent); font-size:.85rem; margin-bottom:8px;}

  .ph{border-radius:14px; object-fit: cover;}
  .ph.a{background:linear-gradient(150deg,#ffca8f,#e8935a);}
  .ph.b{background:linear-gradient(150deg,#f0c9a0,#c98a52);}
  .ph.c{background:linear-gradient(150deg,#e8b27a,#a85c2e);}

  .welcome-split{
    display:grid; grid-template-columns:minmax(0, 1fr) minmax(0, 1fr); gap:24px; align-items:stretch;
    padding:clamp(24px, 4vw, 52px) 6vw clamp(36px, 6vw, 72px);
  }
  .welcome-split .col-text{
    display:flex; flex-direction:column; justify-content:center; align-items:flex-start;
    background:var(--card); border:1px solid var(--line); border-radius:16px; padding:28px;
    box-shadow: 0 10px 30px rgba(232, 147, 90, 0.05);
  }
  .welcome-split .col-text h1, .welcome-split .col-text h2{font-size:2.35rem; line-height:1.12; margin:0 0 14px; font-weight:800; text-align:left;}
  .welcome-split .col-text .stars{margin-bottom:10px;}
  .welcome-split .col-text p{color:var(--muted); font-size:1.02rem; margin:0; line-height:1.75; text-align:left; max-width:45ch;}
  
  .col-product{
    background:var(--card); border:1px solid var(--line); border-radius:16px; padding:28px;
    display:flex; flex-direction:column; justify-content:flex-start; min-width:0;
    box-shadow: 0 10px 30px rgba(232, 147, 90, 0.05);
  }
  .col-product .col-product-title{margin:0 0 14px; font-size:1.2rem; font-weight:700; flex:0 0 auto;}
  .product-list{
    display:flex; flex-direction:column; gap:12px;
    width:100%; flex:0 0 auto; min-width:0;
  }
  .product-list-empty{margin:0; color:var(--muted); line-height:1.6;}
  .pl-item{display:flex; align-items:center; gap:16px; min-width:0; padding:10px; border-radius:16px; cursor:pointer;}
  .pl-item:hover {background: rgba(255,255,255,0.6); transform: translateX(3px);}
  .pl-item:focus-visible{outline:3px solid var(--accent); outline-offset:2px;}
  .pl-item .ph{width:70px; height:70px; flex:0 0 auto; box-shadow: 0 4px 12px rgba(0,0,0,0.08);}
  .pl-info{display:flex; flex-direction:column; min-width:0; overflow-wrap:anywhere; font-size:.95rem; font-weight:600;}
  .pl-info .price{color:var(--accent); font-weight:800; font-size:.9rem; margin-top:4px;}

  @media (max-width:820px){
    .welcome-split{grid-template-columns:1fr; gap:18px; padding:28px 5vw 44px;}
    .welcome-split .col-text, .col-product{padding:24px;}
    .welcome-split .col-text h1, .welcome-split .col-text h2{font-size:2rem;}
    .hero{height: 45vh;}
  }

  @media (max-width:480px){
    .hero{height:42vh;}
    .welcome-split .col-text, .col-product{padding:20px;}
    .welcome-split .col-text h1, .welcome-split .col-text h2{font-size:1.75rem;}
    .welcome-split .col-text p{font-size:.98rem;}
    .pl-item .ph{width:60px; height:60px;}
  }

  footer{
    padding:48px 32px 28px;
    color:var(--muted); font-size:.88rem;
    background:#f4e6d2;
    border-top:1px solid var(--line);
  }
  footer .footer-inner{
    max-width:1120px; margin:0 auto; padding:0;
    display:grid; grid-template-columns:1.25fr 0.7fr 1.45fr 0.65fr; gap:28px 32px; align-items:start;
  }
  footer .footer-col{ min-width:0; }
  footer .footer-brand{ display:flex; align-items:flex-start; gap:16px; justify-content:flex-start; }
  footer .footer-logo{
    width:72px; height:72px; border-radius:50%; object-fit:cover; display:block;
    border:2px solid #fff; box-shadow:0 6px 18px rgba(59,42,30,0.12); flex-shrink:0; background:var(--accent);
  }
  footer .footer-brand-copy{ display:flex; flex-direction:column; gap:6px; min-width:0; }
  footer .footer-brand-text{ color:var(--fg); font-weight:700; font-size:1.25rem; line-height:1.2; display:block; font-family:'Playfair Display', Georgia, serif; }
  footer .footer-slogan{ font-family:'Playfair Display', Georgia, serif; font-style:italic; font-size:.92rem; font-weight:600; color:var(--accent); line-height:1.2; }
  footer .footer-tagline{ margin:0; color:var(--muted); font-size:.85rem; line-height:1.55; max-width:28ch; }
  footer .footer-heading{ margin:0 0 12px; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--accent); }
  footer .footer-item{ display:flex; gap:10px; align-items:baseline; margin-bottom:8px; font-size:.86rem; line-height:1.55; }
  footer .footer-label{ color:var(--fg); font-weight:600; min-width:56px; flex-shrink:0; }
  footer .footer-item > span:last-child{ color:var(--muted); }
  footer a{color:var(--fg); text-decoration:none; font-weight:500;}
  footer .footer-item .footer-link{ color:var(--accent); font-weight:600; word-break:break-word; }
  footer .footer-item .footer-link:hover{ text-decoration:underline; }
  footer a:hover {color: var(--accent);}
  footer .footer-links{ display:flex; flex-direction:column; gap:8px; }
  footer .footer-social-links{ display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
  footer .footer-social-link{ width:36px; height:36px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; }
  footer .footer-social-link.instagram{ background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color:#fff; border:none; }
  footer .footer-social-link.instagram:hover{ filter:brightness(1.1); }
  footer .footer-social-link.facebook{ background:#1877f2; color:#fff; border:none; }
  footer .footer-social-link.facebook:hover{ filter:brightness(1.1); }
  footer .footer-social-link.tiktok{ background:#000; color:#fff; border:none; }
  footer .footer-social-link.tiktok:hover{ filter:brightness(1.1); }
  footer .footer-social-link svg{ width:17px; height:17px; flex-shrink:0; }
  footer .footer-bottom{
    max-width:1120px; margin:32px auto 0; padding-top:18px;
    border-top:1px solid #e4d1b8;
    text-align:center; color:var(--muted); font-size:.82rem; font-weight:600;
  }
  @media (max-width:900px){
    footer .footer-inner{ grid-template-columns:repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width:640px){
    footer{ padding:36px 20px 24px; }
    footer .footer-inner{ grid-template-columns:1fr; gap:22px; }
    footer .footer-brand{ order:-1; flex-direction:column; align-items:center; text-align:center; }
    footer .footer-contact{ order:2; }
    footer .footer-links{ order:3; }
    footer .footer-social{ order:4; }
  }
</style>
</head>
<body>

<?php
$logo_path = 'uploads/logo.png';
$logo_file = dirname(__DIR__) . '/' . $logo_path;
// Pakai filemtime (bukan time()) agar logo tetap bisa di-cache browser/CDN
$fallbackLogo = require dirname(__DIR__) . '/includes/fallback_logo.php';
$logo_src = file_exists($logo_file) ? $logo_path . '?v=' . filemtime($logo_file) : $fallbackLogo;
?>
