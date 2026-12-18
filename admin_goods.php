<?php

declare(strict_types=1);

session_start();
require_once __DIR__ . '/db_goods.php';
require_once __DIR__ . '/functions.php';

function redirectAdmin(string $type, string $msg): void
{
    $_SESSION['goods_flash'] = ['type' => $type, 'msg' => $msg];
    header('Location: admin_goods.php');
    exit;
}

function uploadGoodsImage(string $fieldName, string $title): ?string
{
    if (!isset($_FILES[$fieldName]) || (int) $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ((int) $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        redirectAdmin('error', 'Помилка завантаження файлу зображення.');
    }

    $tmp = $_FILES[$fieldName]['tmp_name'];
    if (!is_uploaded_file($tmp)) {
        redirectAdmin('error', 'Некоректний завантажений файл.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) $finfo->file($tmp);
    $types = [
        'image/jpeg' => '.jpg',
        'image/png'  => '.png',
        'image/webp' => '.webp',
    ];

    if (!isset($types[$mime]) || getimagesize($tmp) === false) {
        redirectAdmin('error', 'Дозволено лише JPG, PNG або WebP.');
    }

    if (filesize($tmp) > 5 * 1024 * 1024) {
        redirectAdmin('error', 'Розмір зображення не має перевищувати 5 МБ.');
    }

    $dir = __DIR__ . '/upload';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        redirectAdmin('error', 'Не вдалося створити папку upload/.');
    }

    $fileName = getRandomFileName($dir, $types[$mime], $title);
    if (!move_uploaded_file($tmp, $dir . '/' . $fileName)) {
        redirectAdmin('error', 'Не вдалося зберегти файл на диск.');
    }

    return 'upload/' . $fileName;
}

function removeLocalImage(?string $relPath): void
{
    if (!$relPath) {
        return;
    }
    $uploadRoot = realpath(__DIR__ . '/upload');
    $fullPath   = realpath(__DIR__ . '/' . ltrim($relPath, '/\\'));
    if ($uploadRoot && $fullPath && str_starts_with($fullPath, $uploadRoot . DIRECTORY_SEPARATOR)) {
        @unlink($fullPath);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_cat') {
        $catname = trim($_POST['catname'] ?? '');
        if ($catname === '') {
            redirectAdmin('error', 'Вкажіть назву категорії.');
        }
        $stmt = mysqli_prepare($db, 'INSERT INTO `categories` (`catname`) VALUES (?)');
        mysqli_stmt_bind_param($stmt, 's', $catname);
        $ok = mysqli_stmt_execute($stmt);
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        redirectAdmin($ok ? 'success' : 'error', $ok ? 'Категорію додано.' : 'Помилка: ' . $err);
    }

    if ($action === 'edit_cat') {
        $catid   = (int) ($_POST['catid'] ?? 0);
        $catname = trim($_POST['catname'] ?? '');
        if ($catid <= 0 || $catname === '') {
            redirectAdmin('error', 'Некоректні дані категорії.');
        }
        $stmt = mysqli_prepare($db, 'UPDATE `categories` SET `catname` = ? WHERE `catid` = ?');
        mysqli_stmt_bind_param($stmt, 'si', $catname, $catid);
        $ok = mysqli_stmt_execute($stmt);
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        redirectAdmin($ok ? 'success' : 'error', $ok ? 'Категорію оновлено.' : 'Помилка: ' . $err);
    }

    if ($action === 'del_cat') {
        $catid = (int) ($_POST['catid'] ?? 0);
        $stmt = mysqli_prepare($db, 'DELETE FROM `categories` WHERE `catid` = ?');
        mysqli_stmt_bind_param($stmt, 'i', $catid);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        redirectAdmin(
            $ok ? 'success' : 'error',
            $ok ? 'Категорію видалено.' : 'Неможливо видалити категорію, доки в ній є товари.'
        );
    }

    if ($action === 'add_good') {
        $namemodel   = trim($_POST['namemodel'] ?? '');
        $catid       = (int) ($_POST['catid'] ?? 0);
        $price       = (float) ($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $imagePath   = uploadGoodsImage('image', $namemodel) ?? '';

        if ($namemodel === '' || $catid <= 0 || $price < 0) {
            redirectAdmin('error', 'Заповніть назву, категорію та ціну товару.');
        }

        $descOrNull = $description !== '' ? $description : null;
        $stmt = mysqli_prepare(
            $db,
            'INSERT INTO `goods` (`namemodel`, `catid`, `Image`, `price`, `description`) VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'sisds', $namemodel, $catid, $imagePath, $price, $descOrNull);
        $ok = mysqli_stmt_execute($stmt);
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            removeLocalImage($imagePath);
            redirectAdmin('error', 'Помилка додавання товару: ' . $err);
        }
        redirectAdmin('success', 'Товар додано.');
    }

    if ($action === 'edit_good') {
        $goodsid     = (int) ($_POST['goodsid'] ?? 0);
        $namemodel   = trim($_POST['namemodel'] ?? '');
        $catid       = (int) ($_POST['catid'] ?? 0);
        $price       = (float) ($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($goodsid <= 0 || $namemodel === '' || $catid <= 0 || $price < 0) {
            redirectAdmin('error', 'Некоректні дані для редагування товару.');
        }

        $sel = mysqli_prepare($db, 'SELECT `Image` FROM `goods` WHERE `goodsid` = ?');
        mysqli_stmt_bind_param($sel, 'i', $goodsid);
        mysqli_stmt_execute($sel);
        $res = mysqli_stmt_get_result($sel);
        $current = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($sel);

        $oldImage = (string) ($current['Image'] ?? '');
        $newImage = uploadGoodsImage('image', $namemodel);
        $finalImage = $newImage ?? $oldImage;
        $descOrNull = $description !== '' ? $description : null;

        $upd = mysqli_prepare(
            $db,
            'UPDATE `goods` SET `namemodel` = ?, `catid` = ?, `Image` = ?, `price` = ?, `description` = ? WHERE `goodsid` = ?'
        );
        mysqli_stmt_bind_param($upd, 'sisdsi', $namemodel, $catid, $finalImage, $price, $descOrNull, $goodsid);
        $ok = mysqli_stmt_execute($upd);
        $err = mysqli_stmt_error($upd);
        mysqli_stmt_close($upd);

        if ($ok && $newImage !== null) {
            removeLocalImage($oldImage);
        }
        redirectAdmin($ok ? 'success' : 'error', $ok ? 'Товар оновлено.' : 'Помилка: ' . $err);
    }

    if ($action === 'del_good') {
        $goodsid = (int) ($_POST['goodsid'] ?? 0);
        $sel = mysqli_prepare($db, 'SELECT `Image` FROM `goods` WHERE `goodsid` = ?');
        mysqli_stmt_bind_param($sel, 'i', $goodsid);
        mysqli_stmt_execute($sel);
        $res = mysqli_stmt_get_result($sel);
        $current = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($sel);

        $del = mysqli_prepare($db, 'DELETE FROM `goods` WHERE `goodsid` = ?');
        mysqli_stmt_bind_param($del, 'i', $goodsid);
        $ok = mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        if ($ok && !empty($current['Image'])) {
            removeLocalImage((string) $current['Image']);
        }
        redirectAdmin($ok ? 'success' : 'error', $ok ? 'Товар видалено.' : 'Помилка видалення.');
    }
}

$flash = $_SESSION['goods_flash'] ?? null;
unset($_SESSION['goods_flash']);

$categories = mysqli_fetch_all(
    mysqli_query($db, 'SELECT `catid`, `catname` FROM `categories` ORDER BY `catid`'),
    MYSQLI_ASSOC
);
$goods = mysqli_fetch_all(
    mysqli_query(
        $db,
        'SELECT g.`goodsid`, g.`namemodel`, g.`catid`, g.`Image`, g.`price`, g.`description`, c.`catname`
         FROM `goods` g
         JOIN `categories` c ON c.`catid` = g.`catid`
         ORDER BY g.`goodsid` DESC'
    ),
    MYSQLI_ASSOC
);
?>
<!DOCTYPE html>
<head>
  <title>Адміністрування каталогу (categories / goods)</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; background: #f4f2ef; color: #1c1917; }
    .box { background: #fff; padding: 18px; border-radius: 12px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { border: 1px solid #d6d3d1; padding: 8px; vertical-align: top; }
    img { width: 64px; height: 64px; object-fit: contain; background: #fafaf9; }
    .flash { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; }
    .success { background: #ecfdf5; color: #065f46; }
    .error { background: #fef2f2; color: #991b1b; }
    .row-form { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    input, select { padding: 6px 8px; }
  </style>
</head>
<body>
  <h1>Адміністрування бази даних «Товари» (Годинники та аксесуари)</h1>

  <?php if ($flash): ?>
    <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
      <?= htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <div class="box">
    <h2>Додати категорію</h2>
    <form method="post" class="row-form">
      <input type="hidden" name="action" value="add_cat">
      <input type="text" name="catname" placeholder="Назва категорії" required>
      <button type="submit">Додати</button>
    </form>
  </div>

  <div class="box">
    <h2>Додати товар</h2>
    <form method="post" enctype="multipart/form-data" class="row-form">
      <input type="hidden" name="action" value="add_good">
      <input type="text" name="namemodel" placeholder="Назва товару (namemodel)" required>
      <select name="catid" required>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['catid'] ?>"><?= htmlspecialchars($c['catname'], ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
      <input type="number" step="0.01" min="0" name="price" placeholder="Ціна" required>
      <input type="text" name="description" placeholder="Опис">
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
      <button type="submit">Додати товар</button>
    </form>
  </div>

  <div class="box">
    <h2>Категорії (<?= count($categories) ?>)</h2>
    <table>
      <tr><th>catid</th><th>catname</th><th>Дії</th></tr>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= (int) $c['catid'] ?></td>
          <td>
            <form method="post" class="row-form">
              <input type="hidden" name="action" value="edit_cat">
              <input type="hidden" name="catid" value="<?= (int) $c['catid'] ?>">
              <input type="text" name="catname" value="<?= htmlspecialchars($c['catname'], ENT_QUOTES, 'UTF-8') ?>" required>
              <button type="submit">Зберегти</button>
            </form>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Видалити категорію?');">
              <input type="hidden" name="action" value="del_cat">
              <input type="hidden" name="catid" value="<?= (int) $c['catid'] ?>">
              <button type="submit">Видалити</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div class="box">
    <h2>Товари (<?= count($goods) ?>)</h2>
    <table>
      <tr><th>goodsid</th><th>Image</th><th>Дані товару (редагування)</th><th>Видалити</th></tr>
      <?php foreach ($goods as $g): ?>
        <tr>
          <td><?= (int) $g['goodsid'] ?></td>
          <td>
            <?php if (!empty($g['Image'])): ?>
              <img src="<?= htmlspecialchars($g['Image'], ENT_QUOTES, 'UTF-8') ?>" alt="">
            <?php endif; ?>
          </td>
          <td>
            <form method="post" enctype="multipart/form-data" class="row-form">
              <input type="hidden" name="action" value="edit_good">
              <input type="hidden" name="goodsid" value="<?= (int) $g['goodsid'] ?>">
              <input type="text" name="namemodel" value="<?= htmlspecialchars($g['namemodel'], ENT_QUOTES, 'UTF-8') ?>" required>
              <select name="catid">
                <?php foreach ($categories as $c): ?>
                  <option value="<?= (int) $c['catid'] ?>" <?= (int) $c['catid'] === (int) $g['catid'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['catname'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <input type="number" step="0.01" min="0" name="price" value="<?= htmlspecialchars((string) $g['price'], ENT_QUOTES, 'UTF-8') ?>" required>
              <input type="text" name="description" value="<?= htmlspecialchars((string) $g['description'], ENT_QUOTES, 'UTF-8') ?>">
              <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
              <button type="submit">Оновити</button>
            </form>
          </td>
          <td>
            <form method="post" onsubmit="return confirm('Видалити товар?');">
              <input type="hidden" name="action" value="del_good">
              <input type="hidden" name="goodsid" value="<?= (int) $g['goodsid'] ?>">
              <button type="submit">Видалити</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>