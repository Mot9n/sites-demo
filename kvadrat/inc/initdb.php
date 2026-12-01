<?php
/* Схема БД, совместимая с SQLite и MySQL, + демо-контент КВАДРАТ. */

$driver = $driver ?? 'sqlite';
$AI  = $driver === 'mysql' ? 'INT NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
$ENG = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id $AI,
    login VARCHAR(64) NOT NULL UNIQUE,
    pass_hash VARCHAR(255) NOT NULL,
    created_at VARCHAR(19) NOT NULL
)$ENG");

$pdo->exec("CREATE TABLE IF NOT EXISTS objects (
    id $AI,
    title VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    price VARCHAR(64) NOT NULL DEFAULT '',
    area VARCHAR(32) NOT NULL DEFAULT '',
    floor VARCHAR(32) NOT NULL DEFAULT '',
    kind VARCHAR(64) NOT NULL DEFAULT '',
    body TEXT NOT NULL,
    photo VARCHAR(255) NULL,
    sort INT NOT NULL DEFAULT 100,
    published TINYINT NOT NULL DEFAULT 1,
    created_at VARCHAR(19) NOT NULL
)$ENG");

$pdo->exec("CREATE TABLE IF NOT EXISTS leads (
    id $AI,
    name VARCHAR(128) NOT NULL,
    phone VARCHAR(32) NOT NULL,
    message TEXT NOT NULL,
    slot VARCHAR(64) NOT NULL DEFAULT '',
    service VARCHAR(128) NOT NULL DEFAULT '',
    status VARCHAR(16) NOT NULL DEFAULT 'new',
    ip_hash CHAR(64) NOT NULL DEFAULT '',
    created_at VARCHAR(19) NOT NULL
)$ENG");

$pdo->exec("CREATE TABLE IF NOT EXISTS logs (
    id $AI,
    level VARCHAR(16) NOT NULL,
    actor VARCHAR(64) NULL,
    action VARCHAR(255) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    created_at VARCHAR(19) NOT NULL
)$ENG");

$st = $pdo->prepare('INSERT INTO users (login, pass_hash, created_at) VALUES (?,?,?)');
$st->execute([cfg('admin_user'), password_hash(cfg('admin_pass'), PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);

$seed = [
    ['2 комнаты · 68 м²', 'Академический, ул. Краснолесья', '12 400 000 ₽', '68', '7/25', 'Новостройка', 'Кухня-гостиная 24 м², спальня, санузел с окном. Панорамные окна на юг, отделка white box. Сдача дома — второй квартал 2026 года.', 'obj-1.svg', 10],
    ['3 комнаты · 84 м²', 'Центр, ул. Гоголя', '18 900 000 ₽', '84', '4/9', 'Квартира', 'Кирпичный дом 2013 года, два санузла, гардеробная. Высокие потолки 3,1 м, окна во двор. Свободна юридически, один собственник.', 'obj-2.svg', 20],
    ['Дом · 164 м²', 'Верхняя Пышма, КП «Сосны»', '21 500 000 ₽', '164', '2 этажа', 'Дом', 'Газобетон, утеплённый фасад, терраса 30 м². Участок 6 соток, гараж на две машины, все коммуникации центральные.', 'obj-3.svg', 30],
    ['1 комната · 41 м²', 'Ботанический, ул. Крестинского', '7 900 000 ₽', '41', '12/17', 'Квартира', 'Светлая студия с лоджией. Панельный дом серии П-44, косметический ремонт 2022 года, остаётся часть мебели.', 'obj-4.svg', 40],
    ['Апартаменты · 55 м²', 'ВИЗ, ул. Татищева', '10 200 000 ₽', '55', '18/24', 'Апартаменты', 'Апарт-комплекс с консьержем, спортзалом и коворкингом. Вид на пруд, панорамное остекление, отделка под чистовую.', 'obj-5.svg', 50],
];

$st = $pdo->prepare('INSERT INTO objects (title, address, price, area, floor, kind, body, photo, sort, created_at)
                     VALUES (?,?,?,?,?,?,?,?,?,?)');
foreach ($seed as $r) {
    $st->execute([$r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], $r[8], date('Y-m-d H:i:s')]);
}

log_event('info', 'Первичная инициализация базы КВАДРАТ', 'система');
