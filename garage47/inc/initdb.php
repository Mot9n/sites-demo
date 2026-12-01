<?php
/* Первичная инициализация БД и демо-контента. */

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    pass_hash TEXT NOT NULL,
    created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    summary TEXT NOT NULL DEFAULT "",
    body TEXT NOT NULL DEFAULT "",
    price TEXT NOT NULL DEFAULT "",
    duration TEXT NOT NULL DEFAULT "",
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
