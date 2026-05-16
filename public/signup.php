<?php
require_once __DIR__ . '/../includes/auth.php';
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        signup(trim($_POST['email']), $_POST['password'], trim($_POST['full_name']));
        header('Location: login.php'); exit;
    } catch (Throwable $e) { $err = $e->getMessage(); }
}
?>
<!doctype html><meta charset="utf-8"><title>Sign up</title>
<form method="post" style="max-width:360px;margin:4rem auto;font-family:system-ui">
  <h1>Create account</h1>
  <?php if ($err) echo "<p style='color:red'>".htmlspecialchars($err)."</p>"; ?>
  <p><input name="full_name" placeholder="Full name" required style="width:100%;padding:.5rem"></p>
  <p><input name="email" type="email" placeholder="Email" required style="width:100%;padding:.5rem"></p>
  <p><input name="password" type="password" placeholder="Password (min 6)" required minlength="6" style="width:100%;padding:.5rem"></p>
  <button style="padding:.6rem 1.2rem">Create account</button>
</form>
