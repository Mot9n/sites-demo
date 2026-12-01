<?php
require __DIR__ . '/inc/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM objects WHERE id = ? AND published = 1');
$st->execute([$id]);
$o = $st->fetch();

if (!$o) {
    http_response_code(404);
    $page_title = 'Объект не найден';
    require __DIR__ . '/inc/head.php';
    require __DIR__ . '/inc/header.php';
    echo '<div class="phead"><div class="wrap"><h1>404</h1><p>Такого объекта нет. <a href="objects.php">Все объекты</a>.</p></div></div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$page_title = $o['title'] . ' — ' . $o['address'];
log_event('info', 'Просмотр объекта #' . $o['id'] . ' «' . $o['title'] . '»', 'гость');

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / <a href="objects.php">Объекты</a> / <?= e($o['title']) ?></nav>
  </div>
</div>
<section style="border-bottom:0">
  <div class="wrap detail">
    <div class="detail__img">
      <?php if ($o['photo']): ?><img src="<?= e(base_url()) ?>/uploads/<?= e($o['photo']) ?>" alt="<?= e($o['title']) ?>"><?php endif; ?>
    </div>
    <div>
      <p class="eyebrow"><?= e($o['kind'] ?: 'Объект') ?> · <?= e($o['address']) ?></p>
      <h1><?= e($o['title']) ?></h1>
      <p style="font-family:var(--serif);font-size:26px;margin:14px 0"><?= e($o['price']) ?></p>
      <div class="specs" style="margin-bottom:18px">
        <?php if ($o['area']): ?><span><?= e($o['area']) ?> м²</span><?php endif; ?>
        <?php if ($o['floor']): ?><span>этаж <?= e($o['floor']) ?></span><?php endif; ?>
        <span>проверено ЕГРН</span>
      </div>
      <div class="prose">
        <?php foreach (preg_split('/\n+/', (string)$o['body']) as $para): ?>
          <p><?= e($para) ?></p>
        <?php endforeach; ?>
      </div>
      <p style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px">
        <a class="btn" href="contacts.php?object=<?= (int)$o['id'] ?>">Записаться на показ</a>
        <a class="btn btn--line" href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>">Позвонить</a>
      </p>
      <p class="note">Показы проводит агент Мария Логинова, ежедневно с 10 до 20.</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
