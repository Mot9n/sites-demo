<?php
/* Подключение к БД: SQLite (по умолчанию) или MySQL — переключается в config.php.
   Возвращает $pdo и $fresh (true, если база пустая и нужна инициализация). */

$driver = cfg('db_driver', 'sqlite');
$fresh = false;

if ($driver === 'mysql') {
    $my = cfg('mysql', []);
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $my['host'] ?? 'localhost',
        (int)($my['port'] ?? 3306),
        $my['db'] ?? ''
    );
    $pdo = new PDO($dsn, $my['user'] ?? '', $my['pass'] ?? '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $count = $pdo->query(
        "SELECT COUNT(*) FROM information_schema.tables
         WHERE table_schema = DATABASE() AND table_name = 'users'"
    )->fetchColumn();
    $fresh = (int)$count === 0;
} else {
    $DB_FILE = $DATA . '/app.sqlite';
    $fresh = !file_exists($DB_FILE);
    $pdo = new PDO('sqlite:' . $DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA foreign_keys = ON');
}
