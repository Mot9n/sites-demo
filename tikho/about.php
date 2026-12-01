<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'О бренде';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / О бренде</nav>
    <h1>Мастерская<br>на Мастеров, 8</h1>
    <p>ТИХО — четыре человека, два стола, промышленная машинка и стеллаж тканей. Шьём то, что сами носим.</p>
  </div>
</div>
<section>
  <div class="wrap split">
    <div class="prose rev">
      <p>Бренд начался с того, что основательница не смогла купить простую льняную рубашку без страз и «молодёжного» кроя. Первую партию из десяти рубашек разобрали знакомые за неделю.</p>
      <p>Мы не делаем сезонных капсул по пятьдесят моделей. В коллекции двенадцать вещей, которые стыкуются между собой, и мы добавляем новые только когда старые перестают шиться.</p>
      <p>Всё шьётся в Петербурге, ткачи — в Иваново. Мы знаем каждого в цепочке по имени, поэтому можем позволить себе не проверять ткань «на ощупь по фото».</p>
      <p>Починить вещь можно бесплатно и через год, и через три. Это не сервис, а способ не выбрасывать хорошее.</p>
    </div>
    <div class="rev">
      <div class="detail__img" style="aspect-ratio:4/5">
        <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=900&q=80&auto=format&fit=crop" alt="">
      </div>
    </div>
  </div>
</section>
<section>
  <div class="wrap">
    <div class="head rev"><h2>Цифры</h2><p>Без «миллиона довольных клиентов».</p></div>
    <div class="values">
      <div class="value rev"><span class="num">2019</span><h3>Год открытия</h3><p>Начали с десяти рубашек и одного стола в арендованном цехе.</p></div>
      <div class="value rev"><span class="num">12</span><h3>Вещей в коллекции</h3><p>Каждая стыкуется с остальными — гардероб собирается без стилиста.</p></div>
      <div class="value rev"><span class="num">4</span><h3>Человека в команде</h3><p>Швея, закройщица, мастер по ремонту и один человек на всё остальное.</p></div>
    </div>
  </div>
</section>
<section class="news">
  <div class="wrap news__in">
    <div><h2>Приходите<br>в шоурум</h2><p><?= e(cfg('address')) ?>. <?= e(cfg('hours')) ?>. Примерочная есть, чай тоже.</p></div>
    <a class="btn" href="contacts.php">Записаться на примерку</a>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
