<?php
include 'db.php';
requireAdmin();
$itemCode = trim($_GET['id'] ?? '');
if (!$itemCode) {
    header('Location: staff.php');
    exit;
}

$stmt = $mysqli->prepare('SELECT item_code, name, category, price, stock FROM inventory WHERE item_code = ?');
$stmt->bind_param('s', $itemCode);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
if (!$item) {
    header('Location: staff.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    if (!$name || !$category || $price <= 0 || $stock < 0) {
        $error = 'Please provide valid values.';
    } else {
        $update = $mysqli->prepare('UPDATE inventory SET name = ?, category = ?, price = ?, stock = ? WHERE item_code = ?');
        $update->bind_param('ssdiss', $name, $category, $price, $stock, $itemCode);
        $update->execute();
        header('Location: staff.php');
        exit;
    }
}
$categories = ['PROTEINS', 'FROZEN', 'CONDIMENTS', 'STAPLES'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Item | CHOW DOWN</title>
  <link rel="stylesheet" href="assets/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <main class="container" style="padding: 3rem 0;">
    <div class="panel" style="padding: 2.5rem;">
      <p class="section-title">EDIT INVENTORY ITEM</p>
      <h1 class="big-heading" style="margin-top: 1rem;">Update stock details</h1>
      <p class="text-muted" style="margin-top: 1rem;">Change the item name, category, unit price or stock count for <?= htmlspecialchars($item['item_code']) ?>.</p>
      <?php if ($error): ?>
        <div class="toast" style="margin-top: 1.5rem; color: var(--accent2);"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" style="margin-top: 2rem; display: grid; gap: 1rem;">
        <input type="text" name="name" class="input" placeholder="Product Name" value="<?= htmlspecialchars($item['name']) ?>" required>
        <select name="category" class="select" required>
          <?php foreach ($categories as $category): ?>
            <option value="<?= htmlspecialchars($category) ?>" <?= $category === $item['category'] ? 'selected' : '' ?>><?= htmlspecialchars($category) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="number" name="price" class="input" step="0.01" min="0" value="<?= number_format($item['price'], 2) ?>" required>
        <input type="number" name="stock" class="input" min="0" value="<?= intval($item['stock']) ?>" required>
        <div style="display:flex; gap:1rem; flex-wrap: wrap;">
          <button type="submit" class="btn btn-primary">SAVE CHANGES</button>
          <a href="staff.php" class="btn btn-soft">CANCEL</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
