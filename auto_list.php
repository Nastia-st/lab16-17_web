<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$sql = 'SELECT `key`, `marka`, `year`, `color`, `cost` FROM `auto`';
$result = mysqli_query($db, $sql);
if (!$result) {
    die('Помилка виконання запиту: ' . mysqli_error($db));
}

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Інформація про автомобілі</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    table { border-collapse: collapse; }
    th, td { padding: 6px 12px; border: 2px solid #333; }
    th { background: #f2f2f2; text-align: left; }
  </style>
</head>
<body>
  <h3>Інформація про автомобілі</h3>

  <?php if (empty($rows)): ?>
    <p>Записів у таблиці <code>auto</code> немає.</p>
  <?php else: ?>
    <table border="3">
      <thead>
        <tr>
          <?php foreach (array_keys($rows[0]) as $column): ?>
            <th><?= htmlspecialchars((string) $column, ENT_QUOTES, 'UTF-8') ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <?php foreach ($row as $value): ?>
              <td><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>