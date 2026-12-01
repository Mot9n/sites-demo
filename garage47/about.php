<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'О сервисе';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / О сервисе</nav>
    <h1>13 лет<br>и 9 подъёмников</h1>
    <p>Мы начинали с двух боксов на Малышева и одной бригады. Сейчас — 24 человека, свой моторный цех и покрасочная камера.</p>
  </div>
</div>
<section>
  <div class="wrap split">
    <div class="prose rev">
      <p>Принцип простой: клиент должен понимать, за что платит. Поэтому диагностика всегда с отчётом, смета — до работ, а старые детали мы показываем и отдаём.</p>
      <p>Работаем с легковыми и лёгким коммерческим транспортом. Не берёмся за то, в чём не разбираемся: если случай не наш, честно скажем и подскажем, к кому ехать.</p>
      <p>Гарантия 24 месяца на работы — не маркетинг, а пункт договора. Не устроит качество — переделаем за свой счёт.</p>
    </div>
    <div class="spec rev" style="margin:0">
      <div><span>Открылись</span><b>2011</b></div>
      <div><span>Боксов</span><b>9</b></div>
      <div><span>Мастеров</span><b>24</b></div>
      <div><span>Гарантия</span><b>24 месяца</b></div>
    </div>
  </div>
</section>
<section>
  <div class="wrap">
    <div class="head rev"><h2>Как мы работаем</h2><p>Четыре шага, ни один из которых не начинается без вашего «да».</p></div>
    <div class="rows">
      <div class="row rev"><span class="num">01</span><div><h3>Заявка и осмотр</h3><p>Записываетесь, приезжаете, мастер слушает и смотрит машину.</p></div><span class="price">бесплатно</span></div>
      <div class="row rev"><span class="num">02</span><div><h3>Диагностика</h3><p>Находим причину, а не симптом. Отчёт с фото и замерами.</p></div><span class="price">1 200 ₽</span></div>
      <div class="row rev"><span class="num">03</span><div><h3>Смета</h3><p>Считаем работы и запчасти. Без вашего согласия не начинаем.</p></div><span class="price">0 ₽</span></div>
      <div class="row rev"><span class="num">04</span><div><h3>Ремонт и выдача</h3><p>Делаем, проверяем на тестовом круге, отдаём с гарантийным талоном.</p></div><span class="price">по смете</span></div>
    </div>
  </div>
</section>
<section style="border-bottom:0">
  <div class="wrap">
    <div class="head rev"><h2>Приезжайте</h2><p><?= e(cfg('address')) ?> · <?= e(cfg('hours')) ?></p></div>
    <a class="btn" href="contacts.php">Выбрать время →</a>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
