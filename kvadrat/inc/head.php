<?php
/** @var array $CFG */
$page_title = $page_title ?? cfg('brand');
$page_desc = $page_desc ?? 'КВАДРАТ — агентство недвижимости в Екатеринбурге. Проверка объекта, ипотека, сделка под ключ.';
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> — <?= e(cfg('brand')) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="#0f241d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,400;9..144,500;9..144,600&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url()) ?>/assets/css/site.css">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' fill='%230f241d'/><rect x='9' y='9' width='14' height='14' fill='none' stroke='%23c9a86a' stroke-width='2'/></svg>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="p-<?= e(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php')) ?>">
