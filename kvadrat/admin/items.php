<?php
require __DIR__ . '/../inc/bootstrap.php';
require_admin();

$table = cfg('entity');
$fields = cfg('fields');
$admin_page = 'items';
$admin_title = 'Список: ' . cfg('entity_many');
$errors = [];

/* удаление */
if (($_GET['del'] ?? '') !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)$_GET['del'];
    $st = $pdo->prepare("DELETE FROM $table WHERE id = ?");
    $st->execute([$id]);
    log_event('info', 'Удалена запись #' . $id);
    flash('Запись удалена');
    redirect('items.php');
}

/* сохранение */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['save'] ?? '') !== '') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $data = [];
    foreach ($fields as [$name, $label, $type, $required]) {
        $val = $_POST[$name] ?? '';
        if ($type === 'image') {
            $up = save_upload($_FILES[$name] ?? []);
            $data[$name] = $up ?: ($_POST['old_' . $name] ?? null);
            continue;
        }
        $val = trim((string)$val);
        if ($required && $val === '') {
            $errors[] = 'Заполните «' . $label . '»';
        }
        $data[$name] = $type === 'number' ? (int)$val : $val;
    }
    $data['published'] = isset($_POST['published']) ? 1 : 0;

    if (!$errors) {
        if ($id > 0) {
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
            $st = $pdo->prepare("UPDATE $table SET $set WHERE id = :id");
            $data['id'] = $id;
            $st->execute($data);
            log_event('info', 'Изменена запись #' . $id);
            flash('Изменения сохранены');
        } else {
            $cols = implode(', ', array_keys($data));
            $ph = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $st = $pdo->prepare("INSERT INTO $table ($cols, created_at) VALUES ($ph, :now)");
            $data['now'] = date('Y-m-d H:i:s');
            $st->execute($data);
            log_event('info', 'Создана запись #' . $pdo->lastInsertId());
            flash('Запись создана');
        }
        redirect('items.php');
    }
}

$edit = null;
if (($eid = (int)($_GET['edit'] ?? 0)) > 0) {
    $st = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
    $st->execute([$eid]);
    $edit = $st->fetch() ?: null;
    $admin_title = $edit ? 'Редактирование' : 'Новая запись';
}

$rows = $pdo->query("SELECT * FROM $table ORDER BY sort, id DESC")->fetchAll();

require __DIR__ . '/_layout.php';

if ($edit !== null || isset($_GET['new'])) {
    ?>
    <div class="panel">
      <form method="post" enctype="multipart/form-data" action="items.php">
        <?= csrf_field() ?>
        <input type="hidden" name="save" value="1">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <?php foreach ($fields as [$name, $label, $type, $required]): ?>
          <div class="fld">
            <label for="f-<?= e($name) ?>"><?= e($label) ?><?= $required ? ' *' : '' ?></label>
            <?php $val = (string)($edit[$name] ?? ''); ?>
            <?php if ($type === 'textarea'): ?>
              <textarea id="f-<?= e($name) ?>" name="<?= e($name) ?>"><?= e($val) ?></textarea>
            <?php elseif ($type === 'image'): ?>
              <input id="f-<?= e($name) ?>" type="file" name="<?= e($name) ?>" accept="image/*">
              <input type="hidden" name="old_<?= e($name) ?>" value="<?= e($val) ?>">
              <?php if ($val): ?><img class="prev" src="../uploads/<?= e($val) ?>" alt=""><label style="font-size:12px;color:var(--mut)"><input type="checkbox" name="<?= e($name) ?>_clear" style="min-height:0"> заменить</label><?php endif; ?>
            <?php else: ?>
              <input id="f-<?= e($name) ?>" name="<?= e($name) ?>" type="<?= $type === 'number' ? 'number' : 'text' ?>" value="<?= e($val) ?>">
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
        <div class="fld">
          <label><input type="checkbox" name="published" style="min-height:0" <?= ($edit['published'] ?? 1) ? 'checked' : '' ?>> Опубликовано</label>
        </div>
        <?php foreach ($errors as $er): ?><p class="err"><?= e($er) ?></p><?php endforeach; ?>
        <div class="actions">
          <button class="btn" type="submit">Сохранить</button>
          <a class="btn btn--line" href="items.php">Отмена</a>
        </div>
      </form>
    </div>
    <?php
    require __DIR__ . '/_end.php';
    exit;
}
?>
<p style="margin:0 0 14px"><a class="btn" href="items.php?new=1">+ Добавить</a></p>
<?php if (!$rows): ?>
  <p class="empty">Пока пусто. Добавьте первую запись.</p>
<?php else: ?>
<?php $cols = array_slice($fields, 0, 3); ?>
<table>
  <thead><tr><th>#</th>
    <?php foreach ($cols as [, $label]): ?><th><?= e($label) ?></th><?php endforeach; ?>
    <th>Статус</th><th>Действия</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td class="mini"><?= (int)$r['id'] ?></td>
      <?php foreach ($cols as $ci => [$fname]): ?>
        <td<?= $ci === 0 ? '' : ' class="mini"' ?>><?= e(mb_substr((string)$r[$fname], 0, $ci === 0 ? 90 : 40)) ?></td>
      <?php endforeach; ?>
      <td><span class="pill <?= $r['published'] ? 'info' : 'done' ?>"><?= $r['published'] ? 'на сайте' : 'скрыто' ?></span></td>
      <td>
        <a class="btn btn--line btn--sm" href="items.php?edit=<?= (int)$r['id'] ?>">Изменить</a>
        <form method="post" action="items.php?del=<?= (int)$r['id'] ?>" style="display:inline" onsubmit="return confirm('Удалить запись?')">
          <?= csrf_field() ?><button class="btn btn--danger btn--sm" type="submit">Удалить</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php require __DIR__ . '/_end.php'; ?>
