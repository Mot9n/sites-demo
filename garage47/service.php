<?php
require __DIR__ . '/inc/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM services WHERE id = ? AND published = 1');
$st->execute([$id]);
$s = $st->fetch();

if (!$s) {
    http_response_code(404);
    $page_title = 'Услуга не найдена';
    require __DIR__ . '/inc/head.php';
    require __DIR__ . '/inc/header.php';
    echo '<div class="phead"><div class="wrap"><h1>404</h1><p>Такой услуги нет. <a href="services.php">Список услуг</a>.</p></div></div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$page_title = $s['title'];
$page_desc = $s['summary'];
log_event('info', 'Просмотр услуги #' . $s['id'] . ' «' . $s['title'] . '»', 'гость');

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / <a href="services.php">Услуги</a> / <?= e($s['title']) ?></nav>
  </div>
</div>
<section style="border-bottom:0">
  <div class="wrap detail">
    <div class="detail__media">
      <?php if ($s['photo']): ?>
        <img src="<?= e(base_url()) ?>/uploads/<?= e($s['photo']) ?>" alt="<?= e($s['title']) ?>">
      <?php else: ?>
        <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=1000&q=80&auto=format&fit=crop" alt="">
      <?php endif; ?>
    </div>
    <div>
      <p class="kicker"><?= e($s['duration'] ?: 'Работа в боксе') ?></p>
      <h1><?= e($s['title']) ?></h1>
      <div class="spec">
        <div><span>Цена</span><b><?= e($s['price'] ?: 'по смете') ?></b></div>
        <div><span>Срок</span><b><?= e($s['duration'] ?: 'уточняется') ?></b></div>
      </div>
      <div class="prose">
        <?php foreach (preg_split('/\n+/', (string)$s['body']) as $p): ?>
          <p><?= e($p) ?></p>
        <?php endforeach; ?>
      </div>
      <p style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px">
        <a class="btn" href="contacts.php?service=<?= (int)$s['id'] ?>">Записаться</a>
        <a class="btn btn--ghost" href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>">Позвонить</a>
      </p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
