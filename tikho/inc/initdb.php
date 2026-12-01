<?php
/* Инициализация БД сайта ТИХО. */

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    pass_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    summary TEXT NOT NULL DEFAULT "",
    body TEXT NOT NULL DEFAULT "",
    price TEXT NOT NULL DEFAULT "",
    sizes TEXT NOT NULL DEFAULT "",
    tag TEXT NOT NULL DEFAULT "",
    photo TEXT,
    sort INTEGER NOT NULL DEFAULT 100,
    published INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS leads (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT NOT NULL,
    message TEXT NOT NULL DEFAULT "",
    slot TEXT NOT NULL DEFAULT "",
    service TEXT NOT NULL DEFAULT "",
    status TEXT NOT NULL DEFAULT "new",
    ip_hash TEXT NOT NULL DEFAULT "",
    created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    level TEXT NOT NULL,
    actor TEXT,
    action TEXT NOT NULL,
    ip TEXT NOT NULL,
    created_at TEXT NOT NULL
)');

$st = $pdo->prepare('INSERT INTO users (login, pass_hash, created_at) VALUES (?,?,?)');
$st->execute([cfg('admin_user'), password_hash(cfg('admin_pass'), PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);

$seed = [
    ['Футболка «Тишина»', 'Хлопок пике 320 г/м²', 'Плотная футболка прямого кроя. Ткань держит форму после сотни стирок, ворот не растягивается. Шьём в Петербурге, партия 40 штук.', '3 400 ₽', 'S M L XL', 'новое', 10],
    ['Рубашка «Поле»', 'Лён, свободный крой', 'Рубашка из ивановского льна с накладными карманами. Свободный крой, мягкая посадка, перламутровые пуговицы.', '7 900 ₽', 'S M L', '', 20],
    ['Брюки «Дюна»', 'Лён и вискоза, прямой крой', 'Прямые брюки с высокой посадкой и защипами. Лён с вискозой — не мнутся в дороге, дышат в жару.', '9 200 ₽', 'S M L XL', '−15%', 30],
    ['Пальто «Долгая прогулка»', 'Шерсть с кашемиром', 'Однобортное пальто ниже колена. Шерсть с кашемиром, подкладка из вискозы, шесть внутренних карманов.', '24 500 ₽', 'S M L', '', 40],
    ['Кардиган «Тёплый»', 'Мериносовая шерсть', 'Кардиган крупной вязки из мериноса. Не колется, не скатывается, подходит поверх рубашки и футболки.', '11 800 ₽', 'M L XL', '', 50],
];

$st = $pdo->prepare('INSERT INTO products (title, summary, body, price, sizes, tag, sort, created_at) VALUES (?,?,?,?,?,?,?,?)');
foreach ($seed as $r) {
    $st->execute([$r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], date('Y-m-d H:i:s')]);
}

log_event('info', 'Первичная инициализация базы ТИХО', 'система');
