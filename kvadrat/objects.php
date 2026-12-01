<?php
require __DIR__ . '/inc/bootstrap.php';
$page_title = 'Объекты';

$kind = (string)($_GET['kind'] ?? '');
$where = [];
$args = [];
if ($kind !== '') {
    $where[] = 'kind = ?';
    $args[] = $kind;
}
$sql = 'SELECT * FROM objects WHERE published = 1' . ($where ? ' AND ' . implode(' AND ', $where) : '');
$st = $pdo->prepare($sql . ' ORDER BY sort, id');
$st->execute($args);
$objects = $st->fetchAll();
$kinds = $pdo->query("SELECT DISTINCT kind FROM objects WHERE published = 1 AND kind <> '' ORDER BY kind")->fetchAll(PDO::FETCH_COLUMN);

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Объекты</nav>
    <h1>Объекты в базе</h1>
    <p>Все объекты прошли юридическую проверку. Показ — в течение двух дней после заявки.</p>
  </div>
</div>
<section>
  <div class="wrap">
    <div class="tabs" role="group" aria-label="Фильтр по типу">
      <a class="tab" aria-pressed="<?= $kind === '' ? 'true' : 'false' ?>" href="objects.php">Все</a>
      <?php foreach ($kinds as $k): ?>
        <a class="tab" aria-pressed="<?= $kind === $k ? 'true' : 'false' ?>" href="objects.php?kind=<?= urlencode($k) ?>"><?= e($k) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if (!$objects): ?>
      <p class="note">По фильтру ничего нет — попробуйте другой тип.</p>
    <?php else: ?>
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
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
