<?php $cur = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<a class="skip" href="#main">К содержимому</a>
<header class="top">
  <a class="logo" href="<?= e(base_url()) ?>/index.php"><b>ГАРАЖ</b>47 <span><?= e(cfg('tagline')) ?></span></a>
  <nav class="nav" aria-label="Разделы">
    <?php foreach (cfg('nav') as [$href, $label]): ?>
      <a href="<?= e(base_url()) ?>/<?= e($href) ?>"<?= $cur === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <a class="tel" href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a>
  <a class="btn btn--sm" href="<?= e(base_url()) ?>/contacts.php">Записаться</a>
  <button class="burger" aria-label="Меню" aria-expanded="false" data-menu>≡</button>
</header>
<main id="main">
