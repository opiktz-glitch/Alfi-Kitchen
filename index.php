<?php 
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Puding, Dessert & Salad Buah Rumahan | Alfi Kitchen';
$pageDescription = 'Pesan puding, dessert, dan salad buah rumahan dari Alfi Kitchen. Dibuat dari bahan pilihan dan dapat dipesan langsung melalui WhatsApp.';

// Fetch products from database along with variant counts and starting price
$stmt = $pdo->query("SELECT p.*, COUNT(pi.id) AS item_count, MIN(CASE WHEN pi.price > 0 THEN pi.price END) AS min_price FROM products p LEFT JOIN product_items pi ON pi.product_id = p.id GROUP BY p.id ORDER BY p.id ASC");
$products = $stmt->fetchAll();

// Fetch hero images
$stmt2 = $pdo->query("SELECT * FROM hero_images ORDER BY id DESC");
$hero_images = $stmt2->fetchAll();
if (!empty($hero_images)) {
    $firstHero = urlencode($hero_images[0]['image']);
    $preloadImage = 'thumb.php?file=' . $firstHero . '&w=640&q=65';
    $preloadImageSrcset = 'thumb.php?file=' . $firstHero . '&w=420&q=65 420w, thumb.php?file=' . $firstHero . '&w=640&q=65 640w, thumb.php?file=' . $firstHero . '&w=800&q=68 800w';
    $preloadImageSizes = '(max-width: 480px) 100vw, (max-width: 768px) 640px, 800px';
} else {
    $preloadImage = 'thumb.php?file=assets%2Fimg%2Fhero.jpg&w=640&q=65';
    $preloadImageSrcset = 'thumb.php?file=assets%2Fimg%2Fhero.jpg&w=420&q=65 420w, thumb.php?file=assets%2Fimg%2Fhero.jpg&w=640&q=65 640w, thumb.php?file=assets%2Fimg%2Fhero.jpg&w=800&q=68 800w';
    $preloadImageSizes = '(max-width: 480px) 100vw, (max-width: 768px) 640px, 800px';
}

$homeSettings = $pdo->query(
	"SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('home_title', 'home_description')"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$homeTitle = $homeSettings['home_title'] ?? "Selamat Datang di\nAlfi Kitchen";
$homeDescription = $homeSettings['home_description'] ?? 'Puding lembut berlapis buah, Dessert manis dalam kemasan praktis, Salad buah bersaus creamy, hingga Wanpaku Sandwich segar — semua dibuat rumahan dari bahan pilihan, siap menemani hari-harimu.';

// SEO: structured data bisnis (JSON-LD)
require_once __DIR__ . '/includes/seo_helpers.php';
$seoSettings = $pdo->query(
	"SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('whatsapp_number', 'footer_address', 'footer_maps', 'footer_instagram', 'footer_facebook', 'footer_tiktok')"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$waDigits = preg_replace('/\D+/', '', (string) ($seoSettings['whatsapp_number'] ?? ''));
$heroWaUrl = $waDigits !== '' ? whatsapp_url($waDigits, 'Halo Alfi Kitchen, saya ingin memesan produk Anda.') : '#menu';

$jsonLd = [
	'@context' => 'https://schema.org',
	'@type' => 'FoodEstablishment',
	'name' => 'Alfi Kitchen',
	'description' => $pageDescription,
	'url' => site_url(''),
	'image' => site_url(file_exists(__DIR__ . '/uploads/logo.png') ? 'uploads/logo.png' : 'assets/img/hero.jpg'),
	'servesCuisine' => ['Puding', 'Dessert', 'Salad Buah'],
	'inLanguage' => 'id',
];
if ($waDigits !== '') {
	$jsonLd['telephone'] = '+' . $waDigits;
}
$storeAddress = trim((string) ($seoSettings['footer_address'] ?? ''));
if ($storeAddress !== '') {
	$jsonLd['address'] = [
		'@type' => 'PostalAddress',
		'streetAddress' => $storeAddress,
		'addressCountry' => 'ID',
	];
	$jsonLd['areaServed'] = $storeAddress;
}
$mapsUrl = trim((string) ($seoSettings['footer_maps'] ?? ''));
if ($mapsUrl !== '') {
	$jsonLd['hasMap'] = $mapsUrl;
}
$sameAs = array_values(array_filter([
	trim((string) ($seoSettings['footer_instagram'] ?? '')),
	trim((string) ($seoSettings['footer_facebook'] ?? '')),
	trim((string) ($seoSettings['footer_tiktok'] ?? '')),
], static fn(string $url): bool => $url !== ''));
if (!empty($sameAs)) {
	$jsonLd['sameAs'] = $sameAs;
}

require_once __DIR__ . '/includes/visit_tracker.php';
record_site_visit($pdo, 'home', 'Beranda');

require 'views/home.view.php';
