<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Автосервис в Екатеринбурге — ремонт без сюрпризов';

$services = $pdo->query('SELECT * FROM services WHERE published = 1 ORDER BY sort, id')->fetchAll();
$leads_today = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE date(created_at) = date('now')")->fetchColumn();

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="hero__l">
    <div>
      <p class="kicker">Малышева 145 · с 2011 года</p>
      <h1>Ремонт<br>без <em>сюрпризов</em></h1>
      <p class="lead">Диагностика за 40 минут, смета до начала работ, гарантия 24 месяца. Если цена изменится — позвоним и спросим раньше, чем возьмём ключи.</p>
      <div class="hero__actions">
        <a class="btn" href="contacts.php">Записаться на диагностику →</a>
        <a class="btn btn--ghost" href="services.php">Прайс на работы</a>
      </div>
    </div>
    <div class="hero__facts">
      <div class="fact"><b data-count="40" data-suffix=" мин">40 мин</b><span>диагностика</span></div>
      <div class="fact"><b data-count="24" data-suffix=" мес">24 мес</b><span>гарантия</span></div>
      <div class="fact"><b data-count="9">9</b><span>подъёмников</span></div>
      <div class="fact"><b data-count="13" data-suffix=" лет">13 лет</b><span>на рынке</span></div>
    </div>
  </div>
  <div class="hero__r">
    <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1400&q=80&auto=format&fit=crop" alt="">
    <span class="giant" aria-hidden="true">47</span>
  </div>
</section>

<div class="ticker" aria-hidden="true">
  <div>
    <span>ТО с регламентом производителя</span><span>Кузовной ремонт</span><span>Электрика и диагностика</span><span>Шиномонтаж</span><span>Развал-схождение</span>
    <span>ТО с регламентом производителя</span><span>Кузовной ремонт</span><span>Электрика и диагностика</span><span>Шиномонтаж</span><span>Развал-схождение</span>
  </div>
</div>

<section>
  <div class="wrap">
    <div class="head rev">
      <h2>Что делаем</h2>
      <p>Цены фиксированные — от них не отступаем без вашего согласия. Сегодня принято заявок: <?= (int)$leads_today ?>.</p>
    </div>
    <div class="rows">
      <?php foreach (array_slice($services, 0, 4) as $i => $s): ?>
        <a class="row rev" href="service.php?id=<?= (int)$s['id'] ?>">
          <span class="num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h3><?= e($s['title']) ?></h3><p><?= e($s['summary']) ?></p></div>
          <span class="price"><?= e($s['price']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:26px"><a class="btn btn--ghost" href="services.php">Все услуги и цены</a></p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev"><h2>Мастера</h2><p>Аттестованы по маркам, в сервисе от 4 лет. Носят сменку и не курят в боксе.</p></div>
    <div class="team">
      <article class="master rev"><div class="ava">ИП</div><h3>Игорь Пахомов</h3><p>Моторный цех. VAG, Kia, Hyundai. Собирает двигатели «в допуске», а не «на глаз».</p></article>
      <article class="master rev"><div class="ava">АС</div><h3>Артём Сорокин</h3><p>Диагностика и электрика. Читает жалобы клиента как схемы — почти всегда прав.</p></article>
      <article class="master rev"><div class="ava">ДК</div><h3>Дмитрий Кунгурцев</h3><p>Кузовной ремонт и покраска. Вытягивает геометрию по контрольным точкам производителя.</p></article>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev"><h2>Говорят клиенты</h2><p>137 отзывов на Яндекс.Картах, средняя оценка 4,8.</p></div>
    <div class="quotes">
      <blockquote class="rev"><p class="stars">★★★★★</p><p>«Приехал с жалобой на коробку, а в итоге поменяли датчик и взяли 2 400 вместо 90 тысяч, которые насчитали в другом сервисе.»</p><footer>Кирилл, Skoda Octavia</footer></blockquote>
      <blockquote class="rev"><p class="stars">★★★★★</p><p>«Второй год вожу сюда обе машины. Записывают быстро, держат в курсе по каждому этапу, ни разу не нашли лишнего.»</p><footer>Марина, Haval Jolion</footer></blockquote>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
