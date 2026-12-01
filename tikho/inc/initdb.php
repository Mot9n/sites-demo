<?php
/* Схема БД, совместимая с SQLite и MySQL, + демо-контент ТИХО. */

$driver = $driver ?? 'sqlite';
$AI  = $driver === 'mysql' ? 'INT NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
$ENG = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id $AI,
    login VARCHAR(64) NOT NULL UNIQUE,
    pass_hash VARCHAR(255) NOT NULL,
    created_at VARCHAR(19) NOT NULL
)$ENG");

$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id $AI,
    title VARCHAR(255) NOT NULL,
    summary VARCHAR(255) NOT NULL DEFAULT '',
    body TEXT NOT NULL,
    price VARCHAR(64) NOT NULL DEFAULT '',
    sizes VARCHAR(64) NOT NULL DEFAULT '',
    tag VARCHAR(64) NOT NULL DEFAULT '',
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
    ['Футболка «Тишина»', 'Хлопок пике 320 г/м²', 'Плотная футболка прямого кроя. Ткань держит форму после сотни стирок, ворот не растягивается. Шьём в Петербурге, партия 40 штук.', '3 400 ₽', 'S M L XL', 'новое', 't-shirt.svg', 10],
    ['Рубашка «Поле»', 'Лён, свободный крой', 'Рубашка из ивановского льна с накладными карманами. Свободный крой, мягкая посадка, перламутровые пуговицы.', '7 900 ₽', 'S M L', '', 'shirt.svg', 20],
    ['Брюки «Дюна»', 'Лён и вискоза, прямой крой', 'Прямые брюки с высокой посадкой и защипами. Лён с вискозой — не мнутся в дороге, дышат в жару.', '9 200 ₽', 'S M L XL', '−15%', 'trousers.svg', 30],
    ['Пальто «Долгая прогулка»', 'Шерсть с кашемиром', 'Однобортное пальто ниже колена. Шерсть с кашемиром, подкладка из вискозы, шесть внутренних карманов.', '24 500 ₽', 'S M L', '', 'coat.svg', 40],
    ['Кардиган «Тёплый»', 'Мериносовая шерсть', 'Кардиган крупной вязки из мериноса. Не колется, не скатывается, подходит поверх рубашки и футболки.', '11 800 ₽', 'M L XL', '', 'cardigan.svg', 50],
];

$st = $pdo->prepare('INSERT INTO products (title, summary, body, price, sizes, tag, photo, sort, created_at)
                     VALUES (?,?,?,?,?,?,?,?,?)');
foreach ($seed as $r) {
    $st->execute([$r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], date('Y-m-d H:i:s')]);
}

log_event('info', 'Первичная инициализация базы ТИХО', 'система');
