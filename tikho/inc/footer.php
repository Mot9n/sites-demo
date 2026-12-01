</main>
<footer class="pg">
  <div class="wrap fgrid">
    <div>
      <p class="fbig">ТИХО</p>
      <p><?= e(cfg('address')) ?></p>
      <p><?= e(cfg('hours')) ?></p>
    </div>
    <div>
      <h4>Магазин</h4>
      <a href="<?= e(base_url()) ?>/catalog.php">Каталог</a>
      <a href="<?= e(base_url()) ?>/delivery.php">Размеры и уход</a>
      <a href="<?= e(base_url()) ?>/delivery.php#return">Возврат</a>
    </div>
    <div>
      <h4>Бренд</h4>
      <a href="<?= e(base_url()) ?>/about.php">О нас</a>
      <a href="<?= e(base_url()) ?>/contacts.php">Контакты</a>
      <a href="<?= e(base_url()) ?>/admin/">Панель администратора</a>
    </div>
    <div>
      <h4>Связь</h4>
      <a href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a>
      <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>
      <a href="#">Telegram</a>
    </div>
  </div>
  <div class="wrap fbot">
    <span>© <?= date('Y') ?> <?= e(cfg('brand')) ?> · демонстрационный сайт</span>
    <span>Сделано на PHP · SQLite</span>
  </div>
</footer>
<script src="<?= e(base_url()) ?>/assets/js/site.js" defer></script>
</body>
</html>
