<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Услуги и цены';
$services = $pdo->query('SELECT * FROM services WHERE published = 1 ORDER BY sort, id')->fetchAll();
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Услуги</nav>
    <h1>Услуги и цены</h1>
    <p>На каждую работу есть регламент и фиксированная цена. Ниже — то, что делаем чаще всего; остальное уточняйте по телефону.</p>
  </div>
</div>
<section>
  <div class="wrap">
    <div class="rows">
      <?php foreach ($services as $i => $s): ?>
        <a class="row rev" href="service.php?id=<?= (int)$s['id'] ?>">
          <span class="num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h3><?= e($s['title']) ?></h3><p><?= e($s['summary']) ?></p></div>
          <span class="price"><?= e($s['price']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="note">Цены указаны за работу без запчастей. Итоговую смету согласуем до начала ремонта.</p>
  </div>
</section>
<section>
  <div class="wrap">
    <div class="head rev"><h2>Не нашли свою поломку?</h2><p>Опишите симптом — мастер скажет по телефону, диагностика нужна или нет.</p></div>
    <a class="btn" href="contacts.php">Записаться на осмотр →</a>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
