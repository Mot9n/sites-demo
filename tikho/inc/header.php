<?php $cur = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<a class="skip" href="#main">К содержимому</a>
<header class="top">
  <a class="mark" href="<?= e(base_url()) ?>/index.php">Тихо<span><?= e(cfg('tagline')) ?></span></a>
  <nav class="nav" aria-label="Разделы">
    <?php foreach (cfg('nav') as [$href, $label]): ?>
      <a href="<?= e(base_url()) ?>/<?= e($href) ?>"<?= $cur === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="tools">
    <a class="cart" href="<?= e(base_url()) ?>/catalog.php">Корзина <b data-cart>0</b></a>
    <button class="burger" aria-label="Меню" aria-expanded="false" data-menu>≡</button>
  </div>
</header>
<main id="main">
