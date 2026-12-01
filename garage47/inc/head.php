<?php
/** @var array $CFG */
$page_title = $page_title ?? cfg('brand');
$page_desc = $page_desc ?? 'Автосервис в Екатеринбурге: диагностика, ТО, кузовной ремонт, электрика. Фиксированные цены, гарантия 24 месяца.';
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> — <?= e(cfg('brand')) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="#0a0a0b">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url()) ?>/assets/css/site.css">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' fill='%230a0a0b'/><text x='16' y='23' font-family='Arial' font-size='15' font-weight='bold' fill='%23d9ff3c' text-anchor='middle'>47</text></svg>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="p-<?= e(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php')) ?>">
