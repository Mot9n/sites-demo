<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Квартиры и дома в Екатеринбурге';

$objects = $pdo->query('SELECT * FROM objects WHERE published = 1 ORDER BY sort, id LIMIT 3')->fetchAll();
$total = (int)$pdo->query('SELECT COUNT(*) FROM objects WHERE published = 1')->fetchColumn();
$kinds = $pdo->query("SELECT DISTINCT kind FROM objects WHERE published = 1 AND kind <> '' ORDER BY kind")->fetchAll(PDO::FETCH_COLUMN);
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<section class="hero" style="border-bottom:1px solid var(--line)">
  <div class="hero__bg" aria-hidden="true">
    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1600&q=80&auto=format&fit=crop" alt="">
    <span class="plan"></span>
  </div>
  <div class="wrap">
    <p class="eyebrow">Екатеринбург · <?= $total + 209 ?> объектов в базе</p>
    <h1>Квартира, <em>в которой</em> хочется жить</h1>
    <p>Проверяем историю объекта, собственников и обременения до показа. Сделку ведём под ключ — от брони до ключей.</p>

    <form class="search" id="search" action="objects.php" method="get">
      <div class="sf"><label for="dist">Район</label>
        <select id="dist" name="dist"><option value="">Любой</option><option>Центр</option><option>Академический</option><option>Ботанический</option><option>Уралмаш</option><option>ВИЗ</option></select></div>
      <div class="sf"><label for="type">Тип</label>
        <select id="type" name="kind"><option value="">Любой</option>
          <?php foreach ($kinds as $k): ?><option><?= e($k) ?></option><?php endforeach; ?>
        </select></div>
      <div class="sf"><label for="rooms">Комнат</label>
        <select id="rooms" name="rooms"><option value="">Любое</option><option>1</option><option>2</option><option>3</option><option>4+</option></select></div>
      <div class="sf"><label for="budget">Бюджет, ₽</label>
        <select id="budget" name="budget"><option value="">Любой</option><option>до 8 млн</option><option>8–15 млн</option><option>15–25 млн</option><option>от 25 млн</option></select></div>
      <button class="btn" type="submit">Показать</button>
    </form>

    <div class="trust">
      <span>11 лет на рынке</span><span>Юрист в каждой сделке</span><span>4,9 на Яндекс.Картах</span><span>Проверка ЕГРН до показа</span>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev">
      <h2>Подборка недели</h2>
      <p>Три объекта, которые прошли проверку и не висят в базе дольше месяца.</p>
    </div>
    <div class="cards">
      <?php foreach ($objects as $o): ?>
        <a class="obj rev" href="object.php?id=<?= (int)$o['id'] ?>">
          <div class="obj__ph">
            <?php if ($o['kind']): ?><span class="obj__tag"><?= e($o['kind']) ?></span><?php endif; ?>
            <?php if ($o['photo']): ?><img src="<?= e(base_url()) ?>/uploads/<?= e($o['photo']) ?>" alt="<?= e($o['title']) ?>"><?php endif; ?>
          </div>
          <div class="obj__body">
            <h3><?= e($o['title']) ?></h3>
            <span class="where"><?= e($o['address']) ?></span>
            <div class="specs">
              <?php if ($o['area']): ?><span><?= e($o['area']) ?> м²</span><?php endif; ?>
              <?php if ($o['floor']): ?><span>этаж <?= e($o['floor']) ?></span><?php endif; ?>
            </div>
            <div class="obj__foot"><span class="money"><?= e($o['price']) ?></span><span class="obj__go">Показ →</span></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:28px"><a class="btn btn--line" href="objects.php">Все объекты</a></p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="calc">
      <div>
        <p class="eyebrow" style="color:var(--brass-deep)">Ипотека</p>
        <h2>Посчитайте платёж<br>без визита в банк</h2>
        <p>Ставка по семейной ипотеке — от 4,6%. Расчёт предварительный, точные условия подберёт брокер.</p>
      </div>
      <div>
        <label for="cost">Стоимость <span id="costOut">12 000 000 ₽</span></label>
        <input id="cost" type="range" min="4000000" max="40000000" step="500000" value="12000000">
        <label for="years">Срок <span id="yearsOut">20 лет</span></label>
        <input id="years" type="range" min="5" max="30" step="1" value="20">
        <div class="out"><span class="sum" id="monthly">61 300 ₽<small>в месяц</small></span><span style="font-size:12px;color:#4a5b52;max-width:16ch">первый взнос 20% · ставка 4,6%</span></div>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head rev"><h2>Как проходит сделка</h2><p>Четыре шага, ни один из которых не оставляет вас с бумагами один на один.</p></div>
    <div class="steps">
      <div class="step rev"><h3>Бриф</h3><p>30 минут по телефону: бюджет, район, сроки, ипотека.</p></div>
      <div class="step rev"><h3>Проверка</h3><p>Выписка ЕГРН, история переходов прав, долги и обременения.</p></div>
      <div class="step rev"><h3>Показы</h3><p>Возим сами, по 4–6 объектов за день вместо десятков вкладок.</p></div>
      <div class="step rev"><h3>Сделка</h3><p>ДКП, аккредитив, банк, ключи. Юрист едет с вами.</p></div>
    </div>
  </div>
</section>

<section style="border-bottom:0">
  <div class="wrap agent">
    <div class="agent__ph">
      <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1000&q=80&auto=format&fit=crop" alt="">
    </div>
    <div class="rev">
      <p class="eyebrow">Ваш агент</p>
      <h2>Мария Логинова</h2>
      <blockquote>«Хорошая квартира — та, где вы будете спать спокойно. Поэтому половину своей работы я трачу на проверку, а не на показы».</blockquote>
      <p class="sign">9 лет в недвижимости · 137 сделок · специализация — центр и новостройки</p>
      <p style="margin-top:20px"><a class="btn" href="contacts.php">Записаться на бриф</a></p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
