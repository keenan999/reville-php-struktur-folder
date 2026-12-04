<?php

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Adidus La Dadas - Sepatu untuk setiap langkah';
$description = 'Temukan sneakers, running, loafers, sepatu formal, flat shoes, dan sandal Adidus La Dadas.';
$catalog = products();
$featuredProducts = array_values(array_filter($catalog, static fn (array $product): bool => (bool) $product['featured']));
usort($featuredProducts, static fn (array $a, array $b): int => $b['sales'] <=> $a['sales']);
$homeProducts = array_slice($featuredProducts ?: $catalog, 0, 4);
$shoeTypes = [
    'sneakers' => 'Sneakers',
    'running' => 'Running',
    'loafers' => 'Loafer',
    'derby' => 'Derby',
    'flats' => 'Flat Shoes',
    'sandals' => 'Sandal',
];
$typeSamples = [];
foreach ($catalog as $product) {
    $typeSamples[$product['category_slug']] ??= $product;
}
$services = [
    ['truck', 'Pengiriman', 'Lihat info pengiriman demo', 'pengiriman'],
    ['return', 'Pengembalian', 'Pelajari alur pengembalian', 'pengembalian'],
    ['support', 'Butuh bantuan?', 'Telepon, email, dan media sosial', 'kontak'],
];
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="home-page">
    <section class="home-hero" aria-labelledby="home-hero-title">
        <picture class="home-hero__media">
            <source media="(max-width: 760px)" srcset="<?= e(url('assets/images/banners/rivelle-campaign-mobile.webp')) ?>">
            <img src="<?= e(url('assets/images/banners/rivelle-campaign.webp')) ?>" alt="Sepatu court warna gading dengan aksen hijau" width="1920" height="800" fetchpriority="high">
        </picture>
        <div class="home-hero__shade" aria-hidden="true"></div>
        <div class="home-hero__content">
            <p class="home-kicker"><span></span> COLECCION 01 <b>·</b> 2026</p>
            <h1 id="home-hero-title">Siluet klasik.<br><em>Langkahmu sendiri.</em></h1>
            <p class="home-hero__description">Sepatu untuk hari-hari yang bergerak. Pilih bentuk yang terasa paling kamu.</p>
            <div class="home-hero__actions">
                <a class="home-button home-button--light" href="<?= e(url('pages/koleksi.php')) ?>">JELAJAHI KOLEKSI <span aria-hidden="true">&rarr;</span></a>
                <a class="home-hero__text-link" href="<?= e(url('pages/koleksi.php?edit=new')) ?>">Lihat rilisan terbaru</a>
            </div>
        </div>
        <p class="home-hero__caption">ADL / EVERYDAY FOOTWEAR</p>
        <a class="home-hero__scroll" href="#pilih-koleksi" aria-label="Lihat koleksi">SCROLL <span aria-hidden="true">&darr;</span></a>
    </section>

    <section class="home-services" aria-label="Informasi layanan">
        <div class="home-services__inner">
            <?php foreach ($services as [$serviceIcon, $label, $detail, $anchor]): ?>
                <a class="home-service" href="<?= e(url('pages/kontak.php#' . $anchor)) ?>">
                    <span class="home-service__icon"><?= icon($serviceIcon) ?></span>
                    <span><strong><?= e($label) ?></strong><small><?= e($detail) ?></small></span>
                    <span class="home-service__arrow" aria-hidden="true">&nearr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section home-departments" id="pilih-koleksi" aria-labelledby="departments-title">
        <div class="home-section__heading">
            <div><p class="home-overline">PILIH GAYAMU</p><h2 id="departments-title">Satu langkah,<br><em>versimu.</em></h2></div>
            <p>Jelajahi koleksi yang dirancang untuk menemani ritme dan gayamu sehari-hari.</p>
        </div>
        <div class="home-department-grid">
            <a class="home-department" href="<?= e(url('pages/koleksi.php?gender=men')) ?>">
                <img src="<?= e(url('assets/images/collections/men.webp')) ?>" alt="Sepatu Adidus La Dadas untuk koleksi Men" width="410" height="643" loading="lazy">
                <span class="home-department__shade"></span>
                <span class="home-department__copy"><small>THE MEN'S EDIT</small><strong>Men</strong><b>JELAJAHI KOLEKSI <i aria-hidden="true">&rarr;</i></b></span>
            </a>
            <a class="home-department" href="<?= e(url('pages/koleksi.php?gender=women')) ?>">
                <img src="<?= e(url('assets/images/collections/women.webp')) ?>" alt="Sepatu Adidus La Dadas untuk koleksi Women" width="410" height="643" loading="lazy">
                <span class="home-department__shade"></span>
                <span class="home-department__copy"><small>THE WOMEN'S EDIT</small><strong>Women</strong><b>JELAJAHI KOLEKSI <i aria-hidden="true">&rarr;</i></b></span>
            </a>
        </div>
    </section>

    <section class="home-featured" aria-labelledby="featured-title">
        <div class="home-section home-featured__inner">
            <div class="home-section__heading home-section__heading--products">
                <div><p class="home-overline">DIPILIH UNTUKMU</p><h2 id="featured-title">Favorit pilihan.</h2><p>Temukan pasangan yang pas untuk keseharianmu.</p></div>
                <a class="home-link" href="<?= e(url('pages/koleksi.php')) ?>">LIHAT SEMUA PRODUK <span aria-hidden="true">&rarr;</span></a>
            </div>
            <div class="product-grid home-product-grid">
                <?php foreach ($homeProducts as $product) productCard($product); ?>
            </div>
        </div>
    </section>

    <section class="home-section home-shoe-types" aria-labelledby="shoe-types-title">
        <div class="home-section__heading home-section__heading--types">
            <div><p class="home-overline">LEBIH DARI SNEAKERS</p><h2 id="shoe-types-title">Cari bentuk yang<br><em>kamu suka.</em></h2></div>
            <a class="home-link" href="<?= e(url('pages/koleksi.php')) ?>">JELAJAHI SEMUA <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="home-type-grid">
            <?php foreach ($shoeTypes as $slug => $label): ?>
                <?php if (!isset($typeSamples[$slug])) continue; ?>
                <a class="home-type-card" href="<?= e(url('pages/koleksi.php?category=' . $slug)) ?>">
                    <span class="home-type-card__image"><img src="<?= e(productImage($typeSamples[$slug])) ?>" alt="" width="640" height="640" loading="lazy"></span>
                    <span class="home-type-card__label"><strong><?= e($label) ?></strong><i aria-hidden="true">&nearr;</i></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-editorial" aria-labelledby="editorial-title">
        <img src="<?= e(url('assets/images/banners/everyday-movement.webp')) ?>" alt="Sepatu Adidus La Dadas dikenakan dalam suasana sehari-hari" width="1392" height="928" loading="lazy">
        <div class="home-editorial__content">
            <p class="home-overline">MADE FOR YOUR EVERYDAY</p>
            <h2 id="editorial-title">Classic by design.<br><em>Made for now.</em></h2>
            <p>Desain yang terasa akrab, dengan detail yang memberi sentuhan berbeda pada setiap langkah.</p>
            <a class="home-button home-button--outline" href="<?= e(url('pages/tentang.php')) ?>">KENALI ADIDUS LA DADAS <span aria-hidden="true">&rarr;</span></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
