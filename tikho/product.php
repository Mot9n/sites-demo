<?php
require __DIR__ . '/inc/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM products WHERE id = ? AND published = 1');
$st->execute([$id]);
$p = $st->fetch();

if (!$p) {
    http_response_code(404);
    $page_title = 'Товар не найден';
    require __DIR__ . '/inc/head.php';
    require __DIR__ . '/inc/header.php';
    echo '<div class="phead"><div class="wrap"><h1>404</h1><p>Такой вещи нет. <a href="catalog.php">Каталог</a>.</p></div></div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$page_title = $p['title'];
$page_desc = $p['summary'];
$sizes = preg_split('/\s+/', trim((string)$p['sizes']), -1, PREG_SPLIT_NO_EMPTY);
$others = $pdo->prepare('SELECT * FROM products WHERE published = 1 AND id <> ? ORDER BY sort LIMIT 3');
$others->execute([$id]);
$others = $others->fetchAll();
log_event('info', 'Просмотр товара #' . $p['id'] . ' «' . $p['title'] . '»', 'гость');

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / <a href="catalog.php">Каталог</a> / <?= e($p['title']) ?></nav>
  </div>
</div>
<section style="border-bottom:0">
  <div class="wrap detail">
    <div class="detail__img p1">
      <?php if ($p['photo']): ?><img src="<?= e(base_url()) ?>/uploads/<?= e($p['photo']) ?>" alt="<?= e($p['title']) ?>"><?php endif; ?>
    </div>
    <div>
      <p class="season"><?= e($p['summary']) ?></p>
      <h1><?= e($p['title']) ?></h1>
      <p class="price-big"><?= e($p['price']) ?></p>
      <?php if ($sizes): ?>
        <p class="note" style="margin:0 0 8px">Размер</p>
        <div class="sizes" data-sizes role="group" aria-label="Размер">
          <?php foreach ($sizes as $i => $s): ?>
            <button type="button" class="size" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($s) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="prose">
        <?php foreach (preg_split('/\n+/', (string)$p['body']) as $para): ?>
          <p><?= e($para) ?></p>
        <?php endforeach; ?>
      </div>
      <p style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px">
        <button class="btn" type="button" data-add="<?= e($p['title']) ?>">В корзину</button>
        <a class="btn btn--line" href="delivery.php">Размеры и уход</a>
      </p>
      <p class="note">Доставка 2–5 дней по России, 400 ₽ курьером по СПб. Обмен 14 дней.</p>
    </div>
  </div>
</section>
<section>
  <div class="wrap">
    <div class="head"><h2>С этим носят</h2><p>Собирается в комплект без усилий.</p></div>
    <div class="grid">
      <?php foreach ($others as $i => $o): ?>
        <a class="card" href="product.php?id=<?= (int)$o['id'] ?>">
          <div class="card__ph p<?= ($i % 5) + 2 ?>">
            <?php if ($o['photo']): ?><img src="<?= e(base_url()) ?>/uploads/<?= e($o['photo']) ?>" alt="<?= e($o['title']) ?>"><?php endif; ?>
          </div>
          <h3><?= e($o['title']) ?></h3>
          <span class="price"><?= e($o['price']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
