<?php

declare(strict_types=1);

session_start();
require_once __DIR__ . '/functions.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$products = loadProducts(__DIR__ . '/products.json');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Колекція годинників та аксесуарів — Додавання товару</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, sans-serif;
      background: #f4f2ef;
      color: #1c1917;
      padding: 24px;
    }
    .container {
      max-width: 1120px;
      margin: 0 auto;
    }
    header {
      background: #141414;
      color: #fff;
      padding: 20px 28px;
      border-radius: 16px;
      margin-bottom: 24px;
    }
    header h1 {
      margin: 0;
      font-size: 22px;
    }
    .layout {
      display: grid;
      grid-template-columns: 360px 1fr;
      gap: 24px;
      align-items: start;
    }
    .card {
      background: #fff;
      border-radius: 16px;
      padding: 22px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
    }
    .card h2 {
      margin: 0 0 16px;
      font-size: 18px;
    }
    .field {
      margin-bottom: 14px;
    }
    .field label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
      color: #44403c;
    }
    .field input,
    .field select,
    .field textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #d6d3d1;
      border-radius: 10px;
      font-size: 14px;
      font-family: inherit;
    }
    .field textarea {
      resize: vertical;
      min-height: 76px;
    }
    .actions {
      display: flex;
      gap: 10px;
      margin-top: 16px;
    }
    .btn {
      flex: 1;
      padding: 10px 14px;
      border-radius: 10px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-primary {
      background: #141414;
      color: #fff;
    }
    .btn-secondary {
      background: #e7e5e4;
      color: #1c1917;
    }
    .flash {
      padding: 12px 16px;
      border-radius: 12px;
      margin-bottom: 16px;
      font-size: 14px;
    }
    .flash.success {
      background: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }
    .flash.error {
      background: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 16px;
    }
    .product-card {
      border: 1px solid #e7e5e4;
      border-radius: 14px;
      padding: 14px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      background: #fafaf9;
      border-radius: 10px;
    }
    .category {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #78716c;
    }
    .title {
      font-weight: 600;
      font-size: 15px;
    }
    .price {
      font-weight: 700;
      color: #b45309;
      font-size: 16px;
    }
    .desc {
      font-size: 13px;
      color: #57534e;
      margin: 0;
    }
    .empty {
      color: #78716c;
      font-size: 14px;
    }
    @media (max-width: 820px) {
      .layout { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>Колекція годинників та аксесуарів</h1>
    </header>

    <?php if ($flash): ?>
      <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <div class="layout">
      <section class="card">
        <h2>Додати новий товар</h2>
        <form action="browserdir.php" name="myForm2" method="post" enctype="multipart/form-data">
          <div class="field">
            <label for="title">Назва товару</label>
            <input type="text" id="title" name="title" placeholder="Наприклад, Brown Leather Belt Watch" required>
          </div>

          <div class="field">
            <label for="category">Категорія</label>
            <select id="category" name="category" required>
              <option value="mens-watches">Mens Watches</option>
              <option value="womens-watches">Womens Watches</option>
              <option value="accessories">Accessories</option>
            </select>
          </div>

          <div class="field">
            <label for="price">Ціна ($)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" placeholder="89.99" required>
          </div>

          <div class="field">
            <label for="description">Опис</label>
            <textarea id="description" name="description" placeholder="Короткий опис товару..."></textarea>
          </div>

          <div class="field">
            <label for="image">Зображення (JPG, PNG, WebP, до 5 МБ)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
          </div>

          <div class="actions">
            <input type="submit" name="add" class="btn btn-primary" value="Додати">
            <input type="reset" class="btn btn-secondary" value="Очистити">
          </div>
        </form>
      </section>

      <section class="card">
        <h2>Додані товари (<?= count($products) ?>)</h2>
        <?php if (empty($products)): ?>
          <p class="empty">Поки що немає доданих товарів. Заповніть форму зліва, щоб завантажити перший.</p>
        <?php else: ?>
          <div class="grid">
            <?php foreach ($products as $item): ?>
              <article class="product-card">
                <img
                  src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>"
                >
                <span class="category"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="price">$<?= number_format((float) $item['price'], 2, '.', '') ?></div>
                <?php if (!empty($item['description'])): ?>
                  <p class="desc"><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </div>
</body>
</html>