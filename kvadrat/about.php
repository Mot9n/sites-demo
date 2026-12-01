<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'О агентстве';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / О нас</nav>
    <h1>11 лет<br>и 137 сделок</h1>
    <p>Мы небольшая команда: два агента, юрист и брокер по ипотеке. Работаем только по Екатеринбургу и знаем район за районом.</p>
  </div>
</div>
<section>
  <div class="wrap split">
    <div class="prose rev">
      <p>Агентство начиналось с проблемы: покупатели боялись «сюрпризов» — двойных продаж, прописанных детей, долгов по коммуналке. Мы построили процесс так, чтобы сюрпризов не было вообще.</p>
      <p>Каждый объект проходит три проверки: ЕГРН, история переходов прав, банкротство и суды собственников. Отчёт даём на руки до внесения задатка — если что-то не сходится, объект в работу не берём.</p>
      <p>Деньги проходят через аккредитив или счёт эскроу. Ключи вы получаете, когда продавец получает свои деньги, — а не «по расписке в машине».</p>
      <p>Наши агенты не берут комиссию с двух сторон одновременно и не работают с объектами, которые не видели вживую.</p>
    </div>
    <div class="rev">
      <div class="detail__img" style="aspect-ratio:4/5">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&q=80&auto=format&fit=crop" alt="">
      </div>
    </div>
  </div>
</section>
<section>
  <div class="wrap">
    <div class="head rev"><h2>Как работает проверка</h2><p>Три шага до того, как вы вообще увидите квартиру.</p></div>
    <div class="steps">
      <div class="step rev"><h3>ЕГРН</h3><p>Сверяем площадь, собственников и обременения с документами.</p></div>
      <div class="step rev"><h3>История</h3><p>Смотрим переходы прав: нет ли частой смены владельцев и опеки.</p></div>
      <div class="step rev"><h3>Долги и суды</h3><p>Коммуналка, банкротство, судебные дела собственника.</p></div>
      <div class="step rev"><h3>Отчёт</h3><p>Выдаём на руки до задатка. Есть вопросы — разбирает юрист.</p></div>
    </div>
  </div>
</section>
<section style="border-bottom:0">
  <div class="wrap">
    <div class="head rev"><h2>Приходите в офис</h2><p><?= e(cfg('address')) ?> · <?= e(cfg('hours')) ?></p></div>
    <a class="btn" href="contacts.php">Записаться на бриф →</a>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
