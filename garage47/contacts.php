<?php
require __DIR__ . '/inc/bootstrap.php';

$sent = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    $slot = trim((string)($_POST['slot'] ?? ''));
    $service = trim((string)($_POST['service'] ?? ''));

    if (mb_strlen($name) < 2) $errors[] = 'Как к вам обращаться?';
    if (strlen(preg_replace('/\D/', '', $phone)) < 10) $errors[] = 'Телефон нужен целиком — 10 цифр минимум.';

    // примитивный антиспам: не чаще раза в 20 секунд с одного IP
    $last = $pdo->prepare('SELECT MAX(created_at) FROM leads WHERE ip_hash = ?');
    $last->execute([hash('sha256', ip())]);
    $lastTs = (string)$last->fetchColumn();
    if ($lastTs !== '' && (time() - strtotime($lastTs)) < 20) {
        $errors[] = 'Заявка уже отправлена — подождите 20 секунд.';
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO leads (name, phone, message, slot, service, status, ip_hash, created_at)
                             VALUES (?,?,?,?,?,"new",?,?)');
        $st->execute([$name, $phone, $message, $slot, $service, hash('sha256', ip()), date('Y-m-d H:i:s')]);
        log_event('info', 'Новая заявка с сайта: ' . $name . ', ' . $phone, 'гость');
        $sent = 'Заявка принята' . ($slot ? ', ' . $slot : '') . '. Мастер позвонит в течение 15 минут.';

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

$services = $pdo->query('SELECT id, title FROM services WHERE published = 1 ORDER BY sort')->fetchAll();
$preset = (int)($_GET['service'] ?? 0);
$page_title = 'Запись в сервис';

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="phead">
  <div class="wrap">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="index.php">Главная</a> / Контакты</nav>
    <h1>Записаться<br>в бокс</h1>
    <p>Выберите окно — мастер перезвонит в течение 15 минут и подтвердит. Или звоните сразу: <?= e(cfg('phone')) ?>.</p>
  </div>
</div>
<section style="border-bottom:0">
  <div class="wrap split">
    <div class="contacts-info rev">
      <div><b>Адрес</b><?= e(cfg('address')) ?></div>
      <div><b>Часы</b><?= e(cfg('hours')) ?></div>
      <div><b>Телефон</b><a href="tel:<?= e(preg_replace('/\D/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a></div>
      <div><b>Почта</b><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a></div>
      <div><b>Что взять с собой</b>Свидетельство о регистрации и сервисную книжку, если есть.</div>
    </div>
    <form class="panel rev" method="post" action="contacts.php" data-ajax>
      <?= csrf_field() ?>
      <div class="field"><label for="name">Имя</label>
        <input id="name" name="name" autocomplete="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
      <div class="field"><label for="phone">Телефон</label>
        <input id="phone" name="phone" type="tel" autocomplete="tel" required placeholder="+7 ___ ___-__-__" value="<?= e($_POST['phone'] ?? '') ?>"></div>
      <div class="field"><label for="service">Услуга</label>
        <select id="service" name="service">
          <?php foreach ($services as $s): ?>
            <option value="<?= (int)$s['id'] ?>"<?= $preset === (int)$s['id'] ? ' selected' : '' ?>><?= e($s['title']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="field"><label>Свободное окно</label>
        <div class="slots" data-slots role="group" aria-label="Время">
          <button type="button" class="slot" aria-pressed="false">Сегодня 15:30</button>
          <button type="button" class="slot" aria-pressed="false">Сегодня 17:00</button>
          <button type="button" class="slot" aria-pressed="false">Завтра 09:00</button>
          <button type="button" class="slot" aria-pressed="false">Завтра 11:30</button>
        </div>
        <input type="hidden" name="slot" id="slot">
      </div>
      <div class="field"><label for="message">Что случилось</label>
        <textarea id="message" name="message" placeholder="Стук в подвеске на неровностях, началось вчера"></textarea>
        <span class="err" role="alert"><?= e(implode(' ', $errors)) ?></span></div>
      <button class="btn" type="submit" style="width:100%">Отправить заявку</button>
      <p class="note">Нажимая кнопку, вы соглашаетесь на обработку персональных данных.</p>
      <div class="msg<?= $sent ? ' on' : '' ?>" id="formMsg"><?= e($sent ?? '') ?></div>
    </form>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
