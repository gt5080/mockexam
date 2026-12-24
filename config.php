<?php
if (PHP_SAPI === 'cli-server') {
    // Local php -S through SSH tunnel: -L 3307:127.0.0.1:3306
    $host = '127.0.0.1';
    $port = 3307;
} else {
    // On the server
    $host = 'localhost';
    $port = 3306;
}

$db = 'np03cs4a250276';
$user = 'np03cs4a250276';
$pass = 'ZmkXvDX8423xXy';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";