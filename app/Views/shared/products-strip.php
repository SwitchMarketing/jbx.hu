<?php
/**
 * „Termékeink” sáv: lapozó a termékcsalád webshop-termékeivel + „Tovább a webshopra” gomb.
 * Bemenet: $productsStrip (App\Libraries\FeaturedProducts::forCategorySlug() eredménye) — ha üres, nem jelenik meg semmi.
 */
if (empty($productsStrip) || empty($productsStrip->items)) {
    return;
}
$shopUrl = base_url('termekek/' . trim((string) ($productsStrip->category->path ?: $productsStrip->category->slug), '/'));
?>
  <!-- Termékeink -->
  <section class="gap shop-style-one products-strip">
    <div class="heading">
      <span>Webshop</span>
      <h2>Termékeink</h2>
    </div>
    <div class="container">
      <div class="products-strip__slider owl-carousel">
        <?php foreach ($productsStrip->items as $item): ?>
          <?php echo view('shop/product-card', ['item' => $item, 'wrapperClass' => 'products-strip__item']); ?>
        <?php endforeach; ?>
      </div>
      <div class="products-strip__footer">
        <div class="products-strip__nav"></div>
        <a href="<?php echo $shopUrl; ?>" class="theme-btn">Tovább a webshopra <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>
  <!-- ./Termékeink -->
