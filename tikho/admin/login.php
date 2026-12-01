<?php
require __DIR__ . '/../inc/bootstrap.php';

if (is_admin()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = trim((string)($_POST['login'] ?? ''));
    $pass = (string)($_POST['pass'] ?? '');

    $st = $pdo->prepare('SELECT * FROM users WHERE login = ?');
    $st->execute([$login]);
    $user = $st->fetch();

    if ($user && password_verify($pass, $user['pass_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['login'];
        log_event('info', 'Вход в панель', $user['login']);
        redirect('index.php');
    }
    $error = 'Неверный логин или пароль';
    log_event('warn', 'Неудачный вход: ' . $login, 'гость');
}
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Вход в панель — <?= e(cfg('brand')) ?></title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="auth">
  <form class="login" method="post">
    <h1><?= e(cfg('brand')) ?></h1>
    <p class="sub">Панель администратора</p>
    <?= csrf_field() ?>
    <label for="login">Логин</label>
    <input id="login" name="login" autocomplete="username" required autofocus>
    <label for="pass">Пароль</label>
    <input id="pass" name="pass" type="password" autocomplete="current-password" required>
    <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
    <button type="submit">Войти</button>
    <p class="hint">Демо-доступ: <b><?= e(cfg('admin_user')) ?></b> / <b><?= e(cfg('admin_pass')) ?></b></p>
    <p class="hint"><a href="../index.php">← на сайт</a></p>
  </form>
</body>
</html>
