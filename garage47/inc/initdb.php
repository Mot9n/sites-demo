<?php
/* Схема БД, совместимая с SQLite и MySQL, + демо-контент.
   $driver приходит из inc/db.php. */

$driver = $driver ?? 'sqlite';
$AI  = $driver === 'mysql' ? 'INT NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
$ENG = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id $AI,
    login VARCHAR(64) NOT NULL UNIQUE,
    pass_hash VARCHAR(255) NOT NULL,
    created_at VARCHAR(19) NOT NULL
)$ENG");

$pdo->exec("CREATE TABLE IF NOT EXISTS services (
    id $AI,
    title VARCHAR(255) NOT NULL,
    summary VARCHAR(255) NOT NULL DEFAULT '',
    body TEXT NOT NULL,
    price VARCHAR(64) NOT NULL DEFAULT '',
    duration VARCHAR(64) NOT NULL DEFAULT '',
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
    ['Компьютерная диагностика', 'Все блоки, отчёт на руки', 'Считываем ошибки по всем электронным блокам, проверяем давление в рампе, компрессию и топливные коррекции. По итогу — распечатка и разбор с мастером.', '1 200 ₽', '40 минут', 10],
    ['Плановое ТО', 'Масло, фильтры, свечи', 'Меняем расходники по регламенту производителя, проверяем 28 точек. Ставим отметку в сервисную книжку, сохраняем гарантию завода.', 'от 4 500 ₽', '2–3 часа', 20],
    ['Кузовной ремонт', 'Стапель, покраска в камере', 'Правка геометрии по контрольным точкам, шпатлёвка, покраска в камере при 60°, полировка. Подбор краски по VIN.', 'по смете', 'от 2 дней', 30],
    ['Электрика', 'Генератор, проводка, оборудование', 'Ищем короткие замыкания, восстанавливаем жгуты, ставим оборудование. Схемы конкретной модели — на подъёмнике, не в интернете.', 'от 2 400 ₽', 'от 1 часа', 40],
    ['Шиномонтаж и развал', 'Стенд 3D-схождения', 'Балансировка на стенде, правка дисков, сезонное хранение колёс. Углы схождения распечатываем до и после.', 'от 1 800 ₽', '50 минут', 50],
];

$st = $pdo->prepare('INSERT INTO services (title, summary, body, price, duration, sort, created_at)
                     VALUES (?,?,?,?,?,?,?)');
foreach ($seed as $row) {
    $st->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $row[5], date('Y-m-d H:i:s')]);
}

log_event('info', 'Первичная инициализация базы и демо-контента', 'система');
