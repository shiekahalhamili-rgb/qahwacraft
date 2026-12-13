<?php
require 'includes/functions.php';

$featured = db()->query("SELECT * FROM products WHERE type = 'beans' AND featured = 1")->fetchAll();
$tools = db()->query("SELECT * FROM products WHERE type = 'tool' AND featured = 1")->fetchAll();
$heroBags = db()->query("SELECT * FROM products WHERE type = 'beans' AND featured = 1 LIMIT 3")->fetchAll();

$title = '';
$user = current_user();
$active = 'home';
include 'includes/header.php';
?>

<?php if (is_vip($user)): ?>
<section class="vip-hero">
  <div>
    <h1>Hi baby</h1>
    <p class="lede">Your coffee corner is ready. Pick anything you love, I saved you a treat.</p>
    <div class="ticket">
      <div class="ticket-off"><b><?= $COUPONS[VIP_COUPON] * 100 ?>%</b> off</div>
      <div class="ticket-body">
        <span>Only yours: <strong><?= VIP_COUPON ?></strong></span>
        <form method="post" action="cart.php"><?= csrf_field() ?><input type="hidden" name="action" value="coupon"><input type="hidden" name="coupon" value="<?= VIP_COUPON ?>">
          <button class="btn sm" type="submit">Apply my discount</button></form>
      </div>
    </div>
  </div>
  <svg class="cup" viewBox="0 0 320 300" role="img" aria-label="A cup of coffee with a heart in the foam">
    <path class="steam" d="M118 62c-18-18 16-28 0-48M160 56c-18-18 16-28 0-48M202 62c-18-18 16-28 0-48"/>
    <ellipse cx="156" cy="262" rx="132" ry="24" fill="#1C1C1C"/>
    <path d="M260 126c58-8 56 82-14 82" fill="none" stroke="#5A002E" stroke-width="20"/>
    <path d="M48 116h216c0 92-44 146-108 146S48 208 48 116z" fill="#5A002E"/>
    <ellipse cx="156" cy="116" rx="108" ry="34" fill="#2C2C2C"/>
    <ellipse cx="156" cy="116" rx="93" ry="26" fill="#8A4B32"/>
    <path d="M156 136c-24-10-48-22-36-34 10-9 28-6 36 3 8-9 26-12 36-3 12 12-12 24-36 34z" fill="#FFE3CF"/>
  </svg>
</section>
<?php else: ?>
<section class="hero">
  <div><?= content('home-hero') ?></div>
  <div class="crate">
    <span class="crate-tag">3 roasters → 1 shipment</span>
    <div class="crate-bags"><?php foreach ($heroBags as $p) echo art($p); ?></div>
    <div class="crate-box"><span>QAHWA CRAFT · 1 BOX</span></div>
  </div>
</section>
<?php endif; ?>

<section><?= content('home-how') ?></section>

<section>
  <div class="sec-head"><h2>Shop by flavor</h2></div>
  <div class="flavors">
    <a class="flavor" data-f="fruity" href="shop.php?flavor=fruity"><h3>Fruity</h3><span class="muted">Apricot, blueberry, blackcurrant</span><span class="go">See coffees →</span></a>
    <a class="flavor" data-f="floral" href="shop.php?flavor=floral"><h3>Floral</h3><span class="muted">Jasmine, rose, bergamot</span><span class="go">See coffees →</span></a>
    <a class="flavor" data-f="chocolatey" href="shop.php?flavor=chocolatey"><h3>Chocolatey</h3><span class="muted">Cocoa, hazelnut, toffee</span><span class="go">See coffees →</span></a>
  </div>
</section>

<section>
  <div class="sec-head"><h2>Fresh this week</h2><a class="btn ghost sm" href="shop.php?type=beans">All coffee</a></div>
  <div class="grid"><?php foreach ($featured as $p) echo product_card($p); ?></div>
</section>

<section class="band"><?= content('home-subscribe') ?></section>

<section>
  <div class="sec-head"><h2>Brew it right</h2><a class="btn ghost sm" href="shop.php?type=tool">All tools</a></div>
  <div class="grid"><?php foreach ($tools as $p) echo product_card($p); ?></div>
</section>

<?php include 'includes/footer.php'; ?>
