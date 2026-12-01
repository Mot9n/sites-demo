<?php
declare(strict_types=1);

/* Общее ядро демо-сайта: сессия, БД, помощники, авторизация, журнал. */

$CFG = require __DIR__ . '/config.php';
$ROOT = dirname(__DIR__);
$DATA = $ROOT . '/data';
$UP = $ROOT . '/uploads';

foreach ([$DATA, $UP] as $d) {
    if (!is_dir($d)) {
        @mkdir($d, 0775, true);
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$DB_FILE = $DATA . '/app.sqlite';
$fresh = !file_exists($DB_FILE);

$pdo = new PDO('sqlite:' . $DB_FILE);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA journal_mode = WAL');
$pdo->exec('PRAGMA foreign_keys = ON');

if ($fresh) {
    require __DIR__ . '/initdb.php';
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cfg(string $key, $default = null)
{
    global $CFG;
    return $CFG[$key] ?? $default;
}

function base_url(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $dir = preg_replace('~/admin$~', '', $dir);
    return $dir === '' ? '' : $dir;
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('Сессия истекла, обновите страницу и отправьте снова.');
    }
}

function ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function log_event(string $level, string $action, ?string $actor = null): void
{
    global $pdo;
    $st = $pdo->prepare('INSERT INTO logs (level, actor, action, ip, created_at) VALUES (?,?,?,?,?)');
    $st->execute([$level, $actor ?? ($_SESSION['user'] ?? 'гость'), $action, ip(), date('Y-m-d H:i:s')]);
}

function is_admin(): bool
{
    return !empty($_SESSION['user']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect(base_url() . '/admin/login.php');
    }
}

function flash(?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

/** Сохраняет загруженное фото: ресайз до 1600px по длинной стороне, jpg. */
function save_upload(array $file): ?string
{
    global $UP;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 8 * 1024 * 1024) {
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info) {
        return null;
    }
    [$w, $h] = $info;
    $src = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($file['tmp_name']),
        IMAGETYPE_PNG  => @imagecreatefrompng($file['tmp_name']),
        IMAGETYPE_WEBP => @imagecreatefromwebp($file['tmp_name']),
        default        => null,
    };
    if (!$src) {
        return null;
    }
    $scale = min(1, 1600 / max($w, $h));
    $nw = max(1, (int)round($w * $scale));
    $nh = max(1, (int)round($h * $scale));
    $dst = imagecreatetruecolor($nw, $nh);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 240, 240, 240));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $name = bin2hex(random_bytes(8)) . '.jpg';
    imagejpeg($dst, $UP . '/' . $name, 86);
    imagedestroy($src);
    imagedestroy($dst);
    return $name;
}

function money(?string $v): string
{
    return $v === null || $v === '' ? '' : $v;
}
