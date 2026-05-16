<?php
// Simple landing page - replace with full UI port as needed.
require_once __DIR__ . '/../includes/auth.php';
$u = current_user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>IBC Library</title>
<style>
body{font-family:system-ui,sans-serif;margin:0;background:#f6f3ee;color:#1c1917}
header{background:#1c1917;color:#f6f3ee;padding:1rem 2rem;display:flex;justify-content:space-between;align-items:center}
.hero{padding:6rem 2rem;text-align:center}
.hero h1{font-size:3rem;margin:0 0 1rem}
a.btn{display:inline-block;padding:.75rem 1.5rem;background:#b8860b;color:#fff;border-radius:.5rem;text-decoration:none;margin:.25rem}
</style></head>
<body>
<header>
  <strong>IBC Library</strong>
  <nav>
    <?php if ($u): ?>
      <a style="color:#f6f3ee" href="dashboard.php">Dashboard</a>
      <a style="color:#f6f3ee" href="logout.php">Sign out</a>
    <?php else: ?>
      <a style="color:#f6f3ee" href="login.php">Sign in</a>
      <a style="color:#f6f3ee" href="signup.php">Join</a>
    <?php endif; ?>
  </nav>
</header>
<section class="hero">
  <h1>IBC – Library Management System</h1>
  <p>Discover. Borrow. Return. Repeat.</p>
  <a class="btn" href="catalog.php">Browse catalog</a>
</section>
</body></html>
