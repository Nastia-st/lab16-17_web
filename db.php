<?php
declare(strict_types=1);

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'avto';

$db = mysqli_connect($host, $user, $pass, $dbname);
if (!$db) {
    die('Помилка підключення до MySQL: ' . mysqli_connect_error());
}

if (!mysqli_set_charset($db, 'utf8mb4')) {
    die('Помилка встановлення кодування utf8mb4: ' . mysqli_error($db));
}