<?php
require __DIR__ . '/../inc/bootstrap.php';
require_admin();

$admin_page = 'dash';
$admin_title = 'Дашборд';

$stats = [
    'Объектов в базе' => (int)$pdo->query('SELECT COUNT(*) FROM ' . cfg('entity'))->fetchColumn(),
    'Опубликовано'    => (int)$pdo->query('SELECT COUNT(*) FROM ' . cfg('entity') . ' WHERE published = 1')->fetchColumn(),
    'Новых заявок'    => (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn(),
    'Заявок за 7 дней' => (int)$pdo->query('SELECT COUNT(*) FROM leads WHERE created_at > ' . $pdo->quote(date('Y-m-d H:i:s', time() - 7 * 86400)))->fetchColumn(),
];
$leads = $pdo->query('SELECT * FROM leads ORDER BY id DESC LIMIT 6')->fetchAll();
$lastlogs = $pdo->query('SELECT * FROM logs ORDER BY id DESC LIMIT 8')->fetchAll();

require __DIR__ . '/_layout.php';
?>
<div class="tiles">
  <?php foreach ($stats as $label => $n): ?>
    <div class="tile"><b><?= $n ?></b><span><?= e($label) ?></span></div>
  <?php endforeach; ?>
</div>

<div class="panel">
  <div class="topbar" style="margin:0 0 12px">
    <h2 style="font-size:17px">Свежие заявки</h2>
    <a class="btn btn--line btn--sm" href="leads.php">Все заявки</a>
  </div>
  <?php if (!$leads): ?>
    <p class="empty">Пока ни одной заявки. Отправьте тестовую через форму на сайте.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Когда</th><th>Имя</th><th>Телефон</th><th>Окно</th><th>Статус</th></tr></thead>
      <tbody>
      <?php foreach ($leads as $l): ?>
        <tr>
          <td class="mini"><?= e($l['created_at']) ?></td>
          <td><?= e($l['name']) ?></td>
          <td><a href="tel:<?= e(preg_replace('/\D/', '', $l['phone'])) ?>"><?= e($l['phone']) ?></a></td>
          <td class="mini"><?= e($l['slot'] ?: '—') ?></td>
          <td><span class="pill <?= e($l['status']) ?>"><?= e($l['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<div class="panel">
  <div class="topbar" style="margin:0 0 12px">
    <h2 style="font-size:17px">Последние события</h2>
    <a class="btn btn--line btn--sm" href="logs.php">Весь журнал</a>
  </div>
  <table>
    <thead><tr><th>Время</th><th>Уровень</th><th>Событие</th><th>IP</th></tr></thead>
    <tbody>
    <?php foreach ($lastlogs as $lg): ?>
      <tr>
        <td class="mini"><?= e($lg['created_at']) ?></td>
        <td><span class="pill <?= $lg['level'] === 'warn' ? 'warn' : 'info' ?>"><?= e($lg['level']) ?></span></td>
        <td><?= e($lg['action']) ?></td>
        <td class="mini"><?= e($lg['ip']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></div></body></html>
