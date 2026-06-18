<?php
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staffId = trim($_POST['staffId'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!$staffId || !$password) {
        $error = 'Staff ID and password are required.';
    } else {
        $stmt = $mysqli->prepare('SELECT name, staff_id, password FROM staff WHERE staff_id = ?');
        $stmt->bind_param('s', $staffId);
        $stmt->execute();
        $stmt->bind_result($name, $staff, $hash);
        if ($stmt->fetch() && hashPassword($password) === $hash) {
            $_SESSION['user'] = ['name' => $name, 'staff_id' => $staff, 'role' => 'admin'];
            header('Location: staff.php');
            exit;
        }
        $error = 'Invalid staff credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Login | CHOW DOWN</title>
  <link rel="stylesheet" href="assets/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <main class="container" style="padding: 3rem 0;">
    <div class="panel" style="padding: 2.5rem;">
      <p class="section-title">STAFF ACCESS PORTAL</p>
      <h1 class="big-heading" style="margin-top: 1rem;">Admin stock management login.</h1>
      <p class="text-muted" style="margin-top: 1rem;">Enter your CHOW_STAFF_ID and password to manage inventory and monitor supply alerts.</p>
      <?php if ($error): ?>
        <div class="toast" style="margin-top: 1.5rem; color: var(--accent2);"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" style="margin-top: 2rem; display: grid; gap: 1rem;">
        <input type="text" name="staffId" class="input" placeholder="CHOW_STAFF_ID" value="<?= htmlspecialchars($_POST['staffId'] ?? '') ?>" required>
        <input type="password" name="password" class="input" placeholder="Password" required>
        <button type="submit" class="btn btn-accent">ENTER PORTAL</button>
      </form>
      <p class="text-muted" style="margin-top: 1.5rem;">Need a customer account? <a href="register.php" style="color: var(--accent);">Register here</a>.</p>
    </div>
  </main>
</body>
</html>
