<?php
require_once __DIR__ . '/../includes/db.php';
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $s = db()->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY title LIMIT 100");
    $s->execute(["%$q%", "%$q%"]);
} else {
    $s = db()->query("SELECT * FROM books ORDER BY title LIMIT 100");
}
$books = $s->fetchAll();
?>
<!doctype html><meta charset="utf-8"><title>Catalog</title>
<body style="font-family:system-ui;max-width:1100px;margin:2rem auto;padding:0 1rem">
<h1>Catalog</h1>
<form><input name="q" value="<?=htmlspecialchars($q)?>" placeholder="Search title or author"><button>Search</button></form>
<table border="1" cellpadding="8" style="width:100%;margin-top:1rem;border-collapse:collapse">
<tr><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th></tr>
<?php foreach ($books as $b): ?>
<tr><td><?=htmlspecialchars($b['title'])?></td><td><?=htmlspecialchars($b['author'])?></td><td><?=htmlspecialchars($b['isbn'] ?? '')?></td><td><?=$b['available_copies']?>/<?=$b['quantity']?></td></tr>
<?php endforeach; ?>
</table>
