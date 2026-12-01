<?php
require __DIR__ . '/../inc/bootstrap.php';
require_admin();

$admin_page = 'logs';
$admin_title = 'Журнал событий';

$level = $_GET['level'] ?? 'all';
$sql = 'SELECT * FROM logs';
if (in_array($level, ['info', 'warn', 'error'], true)) {
    $sql .= ' WHERE level = ' . $pdo->quote($level);
}
$page = max(1, (int)($_GET['p'] ?? 1));
$per = 50;
$total = (int)$pdo->query('SELECT COUNT(*) FROM (' . $sql . ')')->fetchColumn();
$logs = $pdo->query($sql . ' ORDER BY id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per))->fetchAll();

require __DIR__ . '/_layout.php';
?>
<p style="margin:0 0 14px">
  <a class="btn btn--line btn--sm" href="logs.php">Все</a>
  <a class="btn btn--line btn--sm" href="logs.php?level=info">info</a>
  <a class="btn btn--line btn--sm" href="logs.php?level=warn">warn</a>
  <a class="btn btn--line btn--sm" href="logs.php?level=error">error</a>
  <span class="mini" style="margin-left:10px">всего: <?= $total ?></span>
</p>
<table>
  <thead><tr><th>Время</th><th>Уровень</th><th>Кто</th><th>Событие</th><th>IP</th></tr></thead>
  <tbody>
  <?php foreach ($logs as $lg): ?>
    <tr>
      <td class="mini"><?= e($lg['created_at']) ?></td>
      <td><span class="pill <?= $lg['level'] === 'warn' ? 'warn' : 'info' ?>"><?= e($lg['level']) ?></span></td>
      <td class="mini"><?= e($lg['actor'] ?? '—') ?></td>
      <td><?= e($lg['action']) ?></td>
      <td class="mini"><?= e($lg['ip']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php if ($total > $per): ?>
  <p style="margin-top:14px">
    <?php for ($i = 1; $i <= ceil($total / $per); $i++): ?>
      <a class="btn btn--line btn--sm" href="logs.php?p=<?= $i ?><?= $level !== 'all' ? '&level=' . e($level) : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </p>
<?php endif; ?>
<?php require __DIR__ . '/_end.php'; ?>
