<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Каталог';

$tags = $pdo->query("SELECT DISTINCT tag FROM products WHERE published = 1 AND tag <> '' ORDER BY tag")->fetchAll(PDO::FETCH_COLUMN);
$tag = (string)($_GET['tag'] ?? '');
$sql = 'SELECT * FROM products WHERE published = 1';
$args = [];
if ($tag !== '' && in_array($tag, $tags, true)) {
    $sql .= ' AND tag = ?';
    $args[] = $tag;
}
$st = $pdo->prepare($sql . ' ORDER BY sort, id');
$st->execute($args);
$products = $st->fetchAll();

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Каталог</nav>
    <h1>Каталог</h1>
    <p>Все вещи коллекции SS/26. Размеры указаны на карточке, между размерами берите меньший.</p>
    <?php if ($tags): ?>
      <p style="margin-top:20px;display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn--sm <?= $tag === '' ? '' : 'btn--line' ?>" href="catalog.php">Все</a>
        <?php foreach ($tags as $t): ?>
          <a class="btn btn--sm <?= $tag === $t ? '' : 'btn--line' ?>" href="catalog.php?tag=<?= urlencode($t) ?>"><?= e($t) ?></a>
        <?php endforeach; ?>
      </p>
    <?php endif; ?>
  </div>
</div>
<section>
  <div class="wrap">
    <?php if (!$products): ?>
      <p class="note">В этой подборке пока пусто.</p>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($products as $i => $p): ?>
          <a class="card rev" href="product.php?id=<?= (int)$p['id'] ?>">
            <div class="card__ph p<?= ($i % 5) + 1 ?>">
              <?php if ($p['tag']): ?><span class="tag"><?= e($p['tag']) ?></span><?php endif; ?>
              <?php if ($p['photo']): ?><img src="<?= e(base_url()) ?>/uploads/<?= e($p['photo']) ?>" alt="<?= e($p['title']) ?>"><?php endif; ?>
            </div>
            <h3><?= e($p['title']) ?></h3>
            <span class="price"><?= e($p['price']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
