</main>
<footer class="pg">
  <div class="wrap fgrid">
    <div>
      <p class="fbig">Есть <em>стук?</em><br>Приезжайте.</p>
      <p><?= e(cfg('address')) ?></p>
      <p><?= e(cfg('hours')) ?></p>
    </div>
    <div>
      <h4>Связаться</h4>
      <a href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a>
      <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>
      <a href="<?= e(base_url()) ?>/contacts.php">Запись онлайн</a>
    </div>
    <div>
      <h4>Разделы</h4>
      <?php foreach (cfg('nav') as [$href, $label]): ?>
        <a href="<?= e(base_url()) ?>/<?= e($href) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= e(base_url()) ?>/admin/">Панель администратора</a>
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
