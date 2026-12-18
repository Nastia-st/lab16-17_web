<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function renderTable(mysqli $db, string $sql, string $heading): void
{
    echo '<h3>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h3>';

    $result = mysqli_query($db, $sql);
    if (!$result) {
        echo '<p style="color:#b00020;">Помилка запиту: '
            . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8')
            . '</p>';
        return;
    }

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);

    if (empty($rows)) {
        echo '<p>Таблиця порожня або не містить записів.</p>';
        return;
    }

    echo '<table border="3"><thead><tr>';
    foreach (array_keys($rows[0]) as $col) {
        echo '<th>' . htmlspecialchars((string) $col, ENT_QUOTES, 'UTF-8') . '</th>';
    }
    echo '</tr></thead><tbody>';

    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $val) {
            echo '<td>' . htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') . '</td>';
        }
        echo '</tr>';
    }

    echo '</tbody></table><br>';
}

$insertSql = 'INSERT IGNORE INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES (?, ?, ?, ?, ?)';
$stmt = mysqli_prepare($db, $insertSql);
if (!$stmt) {
    die('Помилка підготовки запиту: ' . mysqli_error($db));
}

$key   = 'A7';
$marka = 'BMW';
$year  = '2007-01-11';
$color = 'grey';
$cost  = 30000;

mysqli_stmt_bind_param($stmt, 'ssssi', $key, $marka, $year, $color, $cost);
if (!mysqli_stmt_execute($stmt)) {
    die('Помилка додавання запису: ' . mysqli_stmt_error($stmt));
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Інформація про автомобільні запчастини</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    table { border-collapse: collapse; }
    th, td { padding: 6px 12px; border: 2px solid #333; }
    th { background: #f2f2f2; text-align: left; }
  </style>
</head>
<body>
  <?php
  renderTable($db, 'SELECT * FROM `auto`', 'Інформація про автомобілі');
  renderTable($db, 'SELECT * FROM `supplier`', 'Постачальники');
  renderTable($db, 'SELECT * FROM `auto_parts`', 'Автозапчастини');
  renderTable($db, 'SELECT * FROM `supply`', 'Поставки');
  ?>
</body>
</html>