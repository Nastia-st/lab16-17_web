<?php

declare(strict_types=1);

session_start();
require_once __DIR__ . '/functions.php';

function redirectWithStatus(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithStatus('error', 'Некоректний метод запиту.');
}

$title       = trim($_POST['title'] ?? '');
$category    = trim($_POST['category'] ?? 'mens-watches');
$priceRaw    = $_POST['price'] ?? '';
$description = trim($_POST['description'] ?? '');

if ($title === '' || $category === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
    redirectWithStatus('error', 'Заповніть назву, категорію та коректну ціну товару.');
}

if (!isset($_FILES['image'])) {
    redirectWithStatus('error', 'Файл зображення не передано.');
}

$fileTmpName = $_FILES['image']['tmp_name'];
$errorCode   = (int) $_FILES['image']['error'];

if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив upload_max_filesize у php.ini.',
        UPLOAD_ERR_FORM_SIZE  => 'Розмір файлу перевищив MAX_FILE_SIZE у формі.',
        UPLOAD_ERR_PARTIAL    => 'Файл був завантажений лише частково.',
        UPLOAD_ERR_NO_FILE    => 'Файл не був завантажений.',
        UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова папка.',
        UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск.',
        UPLOAD_ERR_EXTENSION  => 'PHP-розширення зупинило завантаження файлу.',
    ];
    redirectWithStatus('error', $errorMessages[$errorCode] ?? 'Невідома помилка під час завантаження.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime  = (string) $finfo->file($fileTmpName);

$allowedTypes = [
    'image/jpeg' => '.jpg',
    'image/png'  => '.png',
    'image/webp' => '.webp',
];

if (!isset($allowedTypes[$mime])) {
    redirectWithStatus('error', 'Можна завантажувати лише зображення JPG, PNG або WebP.');
}

if (getimagesize($fileTmpName) === false) {
    redirectWithStatus('error', 'Завантажений файл не є коректним зображенням.');
}

$limitBytes = 5 * 1024 * 1024; // 5 МБ
if (filesize($fileTmpName) > $limitBytes) {
    redirectWithStatus('error', 'Розмір зображення не повинен перевищувати 5 МБ.');
}

$uploadDir = __DIR__ . '/upload';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    redirectWithStatus('error', 'Не вдалося створити каталог upload/.');
}

$extension  = $allowedTypes[$mime];
$fileName   = getRandomFileName($uploadDir, $extension, $title);
$targetPath = $uploadDir . '/' . $fileName;

if (!move_uploaded_file($fileTmpName, $targetPath)) {
    redirectWithStatus('error', 'Помилка запису файлу на диск.');
}

$storageFile = __DIR__ . '/products.json';
$products    = loadProducts($storageFile);

$newProduct = [
    'id'          => time() . random_int(100, 999),
    'title'       => $title,
    'category'    => $category,
    'price'       => round((float) $priceRaw, 2),
    'description' => $description,
    'image'       => 'upload/' . $fileName,
    'created_at'  => date('Y-m-d H:i:s'),
];

array_unshift($products, $newProduct);

if (!saveProducts($storageFile, $products)) {
    redirectWithStatus('error', 'Файл збережено, але не вдалося оновити каталог products.json.');
}

redirectWithStatus('success', "Товар «{$title}» та зображення {$fileName} успішно додано!");