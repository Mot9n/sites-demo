<?php
/* Общий каркас панели: сайдбар + шапка. */
$admin_page = $admin_page ?? '';
$entity = cfg('entity');
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($admin_title ?? 'Панель') ?> — <?= e(cfg('brand')) ?></title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="shell">
  <aside class="side">
    <span class="brand"><?= e(cfg('brand')) ?></span>
    <a href="index.php" class="<?= $admin_page === 'dash' ? 'on' : '' ?>">Дашборд</a>
    <a href="items.php" class="<?= $admin_page === 'items' ? 'on' : '' ?>"><?= e(ucfirst(cfg('entity_many'))) ?></a>
    <a href="leads.php" class="<?= $admin_page === 'leads' ? 'on' : '' ?>">Заявки</a>
    <a href="logs.php" class="<?= $admin_page === 'logs' ? 'on' : '' ?>">Журнал</a>
    <a href="../index.php" target="_blank" rel="noopener">Открыть сайт ↗</a>
    <a class="out" href="logout.php">Выйти</a>
  </aside>
  <main class="main">
    <div class="topbar">
      <h1><?= e($admin_title ?? '') ?></h1>
      <span class="who"><?= e($_SESSION['user'] ?? '') ?> · <?= date('d.m.Y H:i') ?></span>
    </div>
    <?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
