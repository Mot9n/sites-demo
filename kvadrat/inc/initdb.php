<?php
/* Инициализация БД сайта КВАДРАТ. */

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    pass_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS objects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    address TEXT NOT NULL,
    price TEXT NOT NULL DEFAULT "",
    area TEXT NOT NULL DEFAULT "",
    floor TEXT NOT NULL DEFAULT "",
    kind TEXT NOT NULL DEFAULT "",
    body TEXT NOT NULL DEFAULT "",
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
    ['2 комнаты · 68 м²', 'Академический, ул. Краснолесья', '12 400 000 ₽', '68', '7/25', 'Новостройка', 'Кухня-гостиная 24 м², спальня, санузел с окном. Панорамные окна на юг, отделка white box. Сдача дома — второй квартал 2026 года.', 10],
    ['3 комнаты · 84 м²', 'Центр, ул. Гоголя', '18 900 000 ₽', '84', '4/9', 'Квартира', 'Кирпичный дом 2013 года, два санузла, гардеробная. Высокие потолки 3,1 м, окна во двор. Свободна юридически, один собственник.', 20],
    ['Дом · 164 м²', 'Верхняя Пышма, КП «Сосны»', '21 500 000 ₽', '164', '2 этажа', 'Дом', 'Газобетон, утеплённый фасад, терраса 30 м². Участок 6 соток, гараж на две машины, все коммуникации центральные.', 30],
    ['1 комната · 41 м²', 'Ботанический, ул. Крестинского', '7 900 000 ₽', '41', '12/17', 'Квартира', 'Светлая студия с лоджией. Панельный дом серии П-44, косметический ремонт 2022 года, остаётся часть мебели.', 40],
    ['Апартаменты · 55 м²', 'ВИЗ, ул. Татищева', '10 200 000 ₽', '55', '18/24', 'Апартаменты', 'Апарт-комплекс с консьержем, спортзалом и коворкингом. Вид на пруд, панорамное остекление, отделка под чистовую.', 50],
];

$st = $pdo->prepare('INSERT INTO objects (title, address, price, area, floor, kind, body, sort, created_at) VALUES (?,?,?,?,?,?,?,?,?)');
foreach ($seed as $r) {
    $st->execute([$r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], date('Y-m-d H:i:s')]);
}

log_event('info', 'Первичная инициализация базы КВАДРАТ', 'система');
