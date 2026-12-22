<?php

require_once __DIR__ . '/env_loader.php';

const APP_NAME = 'InternApply';
const MAX_UPLOAD_BYTES = 10 * 1024 * 1024;
const UPLOAD_DIR = __DIR__ . '/storage/uploads';

date_default_timezone_set('Asia/Kuala_Lumpur');

$dbHost = app_env('DB_HOST');
$dbPort = app_env('DB_PORT', '3306');
$dbName = app_env('DB_NAME');
$dbUser = app_env('DB_USER');
$dbPass = app_env('DB_PASS', '');

if ($dbHost === null || $dbHost === '' || $dbName === null || $dbName === '' || $dbUser === null || $dbUser === '') {
    http_response_code(500);
    exit('Database configuration is missing. Create the .env file using .env.example.');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'|| (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $https,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

if ($dbHost !== 'localhost' && $dbHost !== '127.0.0.1') {
    $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
}

try {
    $pdo = new PDO(
        'mysql:host=' . $dbHost . ';port=' . $dbPort . ';dbname=' . $dbName . ';charset=utf8mb4',
        $dbUser,
        $dbPass,
        $pdoOptions
    );
} catch (PDOException $exception) {
    error_log('InternApply database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the database settings in the server environment.');
}

if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0750, true) && !is_dir(UPLOAD_DIR)) {
    error_log('InternApply could not create the upload directory.');
    http_response_code(500);
    exit('The upload directory is unavailable.');
}