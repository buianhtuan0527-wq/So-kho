<?php
$host = getenv('DB_HOST') ?: 'so-kho.mysql.database.azure.com';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'warehouse';
$user = getenv('DB_USER') ?: 'dtdm';
$pass = getenv('DB_PASS') ?: '';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    Pdo\Mysql::ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt',
];

$conn = new PDO($dsn, $user, $pass, $options);
