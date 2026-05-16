<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/json.php';
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

if ($method === 'GET') {
    if ($id) {
        $s = db()->prepare("SELECT * FROM books WHERE id = ?");
        $s->execute([$id]);
        json_out($s->fetch() ?: ['error' => 'Not found'], $s->rowCount() ? 200 : 404);
    }
    $q = trim($_GET['q'] ?? '');
    if ($q !== '') {
        $s = db()->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY title LIMIT 200");
        $s->execute(["%$q%", "%$q%"]);
    } else {
        $s = db()->query("SELECT * FROM books ORDER BY title LIMIT 200");
    }
    json_out($s->fetchAll());
}

require_staff();
$in = json_input();
if ($method === 'POST') {
    $newId = uuid();
    $stmt = db()->prepare("INSERT INTO books (id,title,author,isbn,publisher,year_published,language,description,category_id,branch_id,shelf_number,cover_image_url,quantity,available_copies)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $newId, $in['title'] ?? '', $in['author'] ?? '', $in['isbn'] ?? null, $in['publisher'] ?? null,
        $in['year_published'] ?? null, $in['language'] ?? 'English', $in['description'] ?? null,
        $in['category_id'] ?? null, $in['branch_id'] ?? null, $in['shelf_number'] ?? null,
        $in['cover_image_url'] ?? null, (int)($in['quantity'] ?? 1), (int)($in['available_copies'] ?? ($in['quantity'] ?? 1)),
    ]);
    json_out(['id' => $newId]);
} elseif ($method === 'PUT' && $id) {
    $fields = ['title','author','isbn','publisher','year_published','language','description','category_id','branch_id','shelf_number','cover_image_url','quantity','available_copies'];
    $sets = []; $vals = [];
    foreach ($fields as $f) { if (array_key_exists($f, $in)) { $sets[] = "$f = ?"; $vals[] = $in[$f]; } }
    if (!$sets) json_out(['error' => 'No fields'], 400);
    $vals[] = $id;
    db()->prepare("UPDATE books SET " . implode(',', $sets) . " WHERE id = ?")->execute($vals);
    json_out(['ok' => true]);
} elseif ($method === 'DELETE' && $id) {
    db()->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
    json_out(['ok' => true]);
} else {
    json_out(['error' => 'Bad request'], 400);
}
