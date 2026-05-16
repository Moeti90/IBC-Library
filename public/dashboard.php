<?php
require_once __DIR__ . '/../includes/auth.php';
$u = current_user();
if (!$u) { header('Location: login.php'); exit; }
$roles = user_roles($u['id']);
$isStaff = (bool)array_intersect($roles, ['super_admin','librarian']);
$stats = [
  'books' => db()->query("SELECT COUNT(*) FROM books")->fetchColumn(),
  'active' => db()->query("SELECT COUNT(*) FROM borrowings WHERE status='active'")->fetchColumn(),
  'members' => db()->query("SELECT COUNT(*) FROM profiles")->fetchColumn(),
];
?>
<!doctype html><meta charset="utf-8"><title>Dashboard</title>
<body style="font-family:system-ui;max-width:1100px;margin:2rem auto;padding:0 1rem">
<h1>Welcome, <?=htmlspecialchars($u['email'])?></h1>
<p>Roles: <?=implode(', ', $roles)?></p>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin:2rem 0">
<?php foreach ($stats as $k => $v): ?>
<div style="border:1px solid #ddd;padding:1.5rem;border-radius:.5rem"><strong style="font-size:2rem"><?=$v?></strong><br><?=ucfirst($k)?></div>
<?php endforeach; ?>
</div>
<nav>
<a href="catalog.php">Catalog</a>
<?php if ($isStaff): ?> | <a href="members.php">Members</a><?php endif; ?>
| <a href="logout.php">Sign out</a>
</nav>
