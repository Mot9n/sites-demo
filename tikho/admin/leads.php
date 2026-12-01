<?php
require __DIR__ . '/../inc/bootstrap.php';
require_admin();

$admin_page = 'leads';
$admin_title = 'Заявки';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['new', 'inwork', 'done'], true) ? $_POST['status'] : 'new';
    $st = $pdo->prepare('UPDATE leads SET status = ? WHERE id = ?');
    $st->execute([$status, $id]);
    log_event('info', 'Заявка #' . $id . ' → статус ' . $status);
    flash('Статус обновлён');
    redirect('leads.php');
}

$filter = $_GET['f'] ?? 'all';
$sql = 'SELECT * FROM leads';
if (in_array($filter, ['new', 'inwork', 'done'], true)) {
    $sql .= " WHERE status = " . $pdo->quote($filter);
}
$leads = $pdo->query($sql . ' ORDER BY id DESC')->fetchAll();

require __DIR__ . '/_layout.php';
?>
<p style="margin:0 0 14px">
  <a class="btn btn--line btn--sm" href="leads.php">Все</a>
  <a class="btn btn--line btn--sm" href="leads.php?f=new">Новые</a>
  <a class="btn btn--line btn--sm" href="leads.php?f=inwork">В работе</a>
  <a class="btn btn--line btn--sm" href="leads.php?f=done">Закрытые</a>
</p>
<?php if (!$leads): ?>
  <p class="empty">Заявок нет.</p>
<?php else: ?>
<table>
  <thead><tr><th>Когда</th><th>Клиент</th><th>Запрос</th><th>Статус</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($leads as $l): ?>
    <tr>
      <td class="mini"><?= e($l['created_at']) ?></td>
      <td><b><?= e($l['name']) ?></b><div class="mini"><a href="tel:<?= e(preg_replace('/\D/', '', $l['phone'])) ?>"><?= e($l['phone']) ?></a></div></td>
      <td><?= e($l['message'] ?: '—') ?><div class="mini"><?= e($l['slot']) ?></div></td>
      <td><span class="pill <?= e($l['status']) ?>"><?= e($l['status']) ?></span></td>
      <td>
        <form method="post" style="display:flex;gap:6px">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
          <select name="status" style="min-height:32px;border:1px solid var(--line);border-radius:6px">
            <?php foreach (['new' => 'новая', 'inwork' => 'в работе', 'done' => 'закрыта'] as $k => $v): ?>
              <option value="<?= $k ?>"<?= $l['status'] === $k ? ' selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn--sm" type="submit">ОК</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php require __DIR__ . '/_end.php'; ?>
