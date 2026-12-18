<?php

declare(strict_types=1);

$db = mysqli_connect('127.0.0.1', 'root', '', 'goods_db');
if (!$db) {
    die('Помилка підключення до БД goods_db: ' . mysqli_connect_error());
}

if (!mysqli_set_charset($db, 'utf8mb4')) {
    die('Помилка кодування utf8mb4: ' . mysqli_error($db));
}