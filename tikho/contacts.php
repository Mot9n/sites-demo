<?php
require __DIR__ . '/inc/bootstrap.php';

$errors = [];
$sent = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if (mb_strlen($name) < 2) $errors[] = 'Как к вам обращаться?';
    if (strlen(preg_replace('/\D/', '', $phone)) < 10) $errors[] = 'Телефон нужен целиком — 10 цифр минимум.';

    $last = $pdo->prepare('SELECT MAX(created_at) FROM leads WHERE ip_hash = ?');
    $last->execute([hash('sha256', ip())]);
    $lastTs = (string)$last->fetchColumn();
    if ($lastTs !== '' && (time() - strtotime($lastTs)) < 20) $errors[] = 'Заявка уже отправлена — подождите 20 секунд.';

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO leads (name, phone, message, slot, service, status, ip_hash, created_at)
                             VALUES (?,?,?,"",?, "new", ?, ?)');
        $st->execute([$name, $phone, $message, 'примерка', hash('sha256', ip()), date('Y-m-d H:i:s')]);
        log_event('info', 'Заявка на примерку: ' . $name . ', ' . $phone, 'гость');
        $sent = 'Записали. Перезвоним, чтобы подтвердить время.';
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['message' => $sent], JSON_UNESCAPED_UNICODE);
            exit;
        }
    } elseif (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(422);
        echo json_encode(['message' => implode(' ', $errors)], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$page_title = 'Контакты';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Контакты</nav>
    <h1>Шоурум<br>и связь</h1>
    <p>Пишите или приходите. На примерку лучше записаться — примерочная одна.</p>
  </div>
</div>
<section style="border-bottom:0">
  <div class="wrap split">
    <div class="contact-list rev">
      <div><b>Адрес</b><?= e(cfg('address')) ?></div>
      <div><b>Часы</b><?= e(cfg('hours')) ?></div>
      <div><b>Телефон</b><a href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a></div>
      <div><b>Почта</b><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a></div>
      <div><b>Оптовым покупателям</b>Пишите на почту с темой «опт» — пришлём условия и образцы ткани.</div>
    </div>
    <form class="panel rev" method="post" action="contacts.php" data-ajax>
      <?= csrf_field() ?>
      <div class="field"><label for="name">Имя</label><input id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
      <div class="field"><label for="phone">Телефон</label><input id="phone" name="phone" type="tel" required value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+7 ___ ___-__-__"></div>
      <div class="field"><label for="message">Комментарий</label><textarea id="message" name="message" placeholder="Хочу записаться на примерку в субботу"></textarea>
        <span class="err" role="alert"><?= e(implode(' ', $errors)) ?></span></div>
      <button class="btn" type="submit" style="width:100%">Записаться на примерку</button>
      <p class="note">Нажимая кнопку, вы соглашаетесь на обработку персональных данных.</p>
      <div class="msg<?= $sent ? ' on' : '' ?>" id="formMsg"><?= e($sent ?? '') ?></div>
    </form>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
