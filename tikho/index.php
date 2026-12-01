<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Базовый гардероб из натуральных тканей';

$products = $pdo->query('SELECT * FROM products WHERE published = 1 ORDER BY sort, id')->fetchAll();
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="hero__txt">
    <p class="season">Коллекция SS/26 · лён и хлопок</p>
    <h1>Тихие вещи,<br>которые<br>носят <em>годами</em></h1>
    <p>Небольшая мастерская в Петербурге. Шьём базовый гардероб из натуральных тканей: без логотипов, страз и сезонных фокусов.</p>
    <div class="hero__row">
      <a class="btn" href="catalog.php">Смотреть коллекцию</a>
      <a class="btn btn--line" href="about.php">Как мы шьём</a>
    </div>
    <div class="hero__meta"><span>Лён · хлопок · шерсть</span><span>Пошив в России</span><span>Доставка 2–5 дней</span></div>
  </div>
  <div class="hero__img">
    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200&q=80&auto=format&fit=crop" alt="">
    <span class="ss" aria-hidden="true">SS/26</span>
    <span class="vert">Lookbook</span>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev">
      <h2>Новая коллекция</h2>
      <p>12 вещей, которые собираются между собой в любой комбинации. Первая партия — по 40 экземпляров.</p>
    </div>
    <div class="grid">
      <?php foreach (array_slice($products, 0, 4) as $i => $p): ?>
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
    <p style="margin-top:28px"><a class="btn btn--line" href="catalog.php">Весь каталог</a></p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev"><h2>Почему так дорого и так просто</h2><p>Три правила, из которых вырос бренд.</p></div>
    <div class="values">
      <div class="value rev"><span class="num">01</span><h3>Ткань важнее принта</h3><p>Лён из Иваново, хлопок-пике 320 г/м², шерсть с кашемиром. Держит форму после сотни стирок.</p></div>
      <div class="value rev"><span class="num">02</span><h3>Шьём малыми партиями</h3><p>40 штук на модель. Не залипаем на складе и не шьём «на свалку» — поэтому цена без распродаж.</p></div>
      <div class="value rev"><span class="num">03</span><h3>Чиним бесплатно</h3><p>Порвался шов или оторвалась пуговица — приносите. Починим в мастерской за неделю.</p></div>
    </div>
  </div>
</section>

<section class="news">
  <div class="wrap news__in">
    <div><h2>Письмо<br>раз в месяц</h2><p>Новые вещи, остатки размеров и заметки из мастерской. Без «горящих скидок».</p></div>
    <form id="sub">
      <input type="email" id="mail" placeholder="ваша@почта.ру" aria-label="E-mail" required>
      <button class="btn" type="submit">Подписаться</button>
      <p class="note" id="subnote">Отписка одним кликом в любом письме.</p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
