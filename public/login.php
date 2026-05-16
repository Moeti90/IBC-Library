<?php
require_once __DIR__ . '/../includes/auth.php';
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($u) { header('Location: dashboard.php'); exit; }
    $err = 'Invalid credentials';
}
?>
<!doctype html><meta charset="utf-8"><title>Sign in</title>
<form method="post" style="max-width:360px;margin:4rem auto;font-family:system-ui">
  <h1>Sign in</h1>
  <?php if ($err) echo "<p style='color:red'>$err</p>"; ?>
  <p><input name="email" type="email" placeholder="Email" required style="width:100%;padding:.5rem"></p>
  <p><input name="password" type="password" placeholder="Password" required style="width:100%;padding:.5rem"></p>
  <button style="padding:.6rem 1.2rem">Sign in</button>
  <p><a href="signup.php">Create account</a></p>
</form>
