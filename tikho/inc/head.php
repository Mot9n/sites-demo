<?php
/** @var array $CFG */
$page_title = $page_title ?? cfg('brand');
$page_desc = $page_desc ?? 'ТИХО — небольшой бренд одежды из Петербурга. Лён, хлопок, шерсть. Базовые вещи, которые носят годами.';
?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> — <?= e(cfg('brand')) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="#f4efe6">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url()) ?>/assets/css/site.css">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' fill='%23f4efe6'/><text x='16' y='23' font-family='Georgia' font-size='16' fill='%23b0552e' text-anchor='middle'>Т</text></svg>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="p-<?= e(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php')) ?>">
