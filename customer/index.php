<?php
$pageTitle = 'Storefront — Kerala Textile & Chicco UI';
require_once __DIR__ . '/../includes/header.php';
$catalog = get_catalog();
$q = strtolower(trim((string)($_GET['q'] ?? '')));
$activeTab = $_GET['tab'] ?? 'all';
$filtered = array_filter($catalog, function ($p) use ($q) {
    if ($q === '') return true;
    return strpos(strtolower($p['title']), $q) !== false || strpos(strtolower($p['short_desc']), $q) !== false;
});
if (empty($filtered)) $filtered = $catalog;
?>
<main class="page-wrap">
  <section class="hero-slider" data-hero-slider aria-label="Featured textile showcase">
    <button type="button" class="slider-arrow prev" aria-label="Previous slide">‹</button>
    <button type="button" class="slider-arrow next" aria-label="Next slide">›</button>
    <div class="hero-slides">
      <div class="hero-slide">
        <img src="../assets/images/slide-kasavu.jpg" alt="Kerala Handloom Kasavu Slider">
        <div class="hero-slide-panel">
          <h1>Kerala Handloom &amp; Kasavu Edit</h1>
          <p>Authentic Balaramapuram weaves, festive sarees, and soft cotton essentials.</p>
          <a class="btn-pill-red" href="#kerala-category">Shop Kerala</a>
        </div>
      </div>
      <div class="hero-slide">
        <img src="../assets/images/slide-festive.jpg" alt="Festive Sarees and Family Combos">
        <div class="hero-slide-panel">
          <h1>Festive Silk &amp; Family Combos</h1>
          <p>Coordinated sets for Onam, weddings, and celebrations with fast delivery.</p>
          <a class="btn-pill-red" href="#catalog">Explore Offers</a>
        </div>
      </div>
      <div class="hero-slide">
        <img src="../assets/images/slide-kids.jpg" alt="Kids Cotton and Daily Care">
        <div class="hero-slide-panel">
          <h1>Kids Cotton &amp; Daily Care</h1>
          <p>Breathable fabrics and gentle care products for babies and toddlers.</p>
          <a class="btn-pill-red" href="#catalog">View Catalog</a>
        </div>
      </div>
    </div>
    <div class="slider-dots">
      <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
      <button type="button" class="slider-dot" aria-label="Slide 2"></button>
      <button type="button" class="slider-dot" aria-label="Slide 3"></button>
    </div>
  </section>

  <section class="trust-strip">
    <div class="trust-item"><div class="trust-icon">★</div><div><strong>Kerala Handloom Direct</strong>Authentic weaves &amp; textiles</div></div>
    <div class="trust-item"><div class="trust-icon">🛡</div><div><strong>Secure Ordering</strong>Fast checkout from home</div></div>
    <div class="trust-item"><div class="trust-icon">↻</div><div><strong>Click &amp; Collect</strong>Zero pickup fee in store</div></div>
    <div class="trust-item"><div class="trust-icon">💬</div><div><strong>Specialist Support</strong>Size &amp; fabric guidance</div></div>
  </section>

  <section class="section-band" id="kerala-category">
    <div class="intro-center">
      <h2>Kerala Company Category</h2>
      <p>Kasavu &amp; Mundu, Festive Sarees, Kids &amp; Family Sets, plus everyday baby care.</p>
    </div>
    <div class="category-grid-3">
      <a class="cat-tile" href="#catalog"><img src="../assets/images/cat-kasavu.jpg" alt="Kasavu & Mundu"><div class="cat-tile-caption"><strong>Kasavu &amp; Mundu</strong><span>Handloom weaves</span></div></a>
      <a class="cat-tile" href="#catalog"><img src="../assets/images/cat-sarees.jpg" alt="Festive Sarees"><div class="cat-tile-caption"><strong>Festive Sarees</strong><span>Silk &amp; tissue</span></div></a>
      <a class="cat-tile" href="#catalog"><img src="../assets/images/cat-kids-ethnic.jpg" alt="Kids & Family Sets"><div class="cat-tile-caption"><strong>Kids &amp; Family Sets</strong><span>Cotton &amp; ethnic</span></div></a>
    </div>
  </section>

  <section class="section-band tinted" id="catalog">
    <div class="cat-pill-bar">
      <button type="button" class="cat-chip active" data-cat="all">All Categories</button>
      <button type="button" class="cat-chip" data-cat="kerala">Kerala Company</button>
      <button type="button" class="cat-chip" data-cat="care">Baby &amp; Fabric Care</button>
      <button type="button" class="cat-chip" data-cat="footwear">Footwear</button>
      <button type="button" class="cat-chip" data-cat="gear">Gear</button>
    </div>
    <div class="tabs-row">
      <button type="button" class="tab-btn <?= $activeTab === 'all' ? 'active' : '' ?>" data-tab="all">Promotions</button>
      <button type="button" class="tab-btn <?= $activeTab === 'nou' ? 'active' : '' ?>" data-tab="nou">New</button>
      <button type="button" class="tab-btn <?= $activeTab === 'oferte' ? 'active' : '' ?>" data-tab="oferte">Best Offers</button>
    </div>
    <div class="products-grid-5" id="storefront-products">
      <?php foreach ($filtered as $p): ?>
        <?php include __DIR__ . '/_product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section-band">
    <div class="intro-center"><h2>Journal &amp; Guides</h2></div>
    <div class="blog-grid-3">
      <div class="blog-tile"><img src="../assets/images/blog-1.jpg" alt=""><div class="blog-caption">Choosing breathable cotton layers</div></div>
      <div class="blog-tile"><img src="../assets/images/blog-2.jpg" alt=""><div class="blog-caption">Washing &amp; care for delicate fabrics</div></div>
      <div class="blog-tile"><img src="../assets/images/blog-3.jpg" alt=""><div class="blog-caption">Weekend travel checklist</div></div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
