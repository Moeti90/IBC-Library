<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/json.php';
$method = $_SERVER['REQUEST_METHOD'];
$u = require_auth();
$roles = user_roles($u['id']);
$isStaff = (bool)array_intersect($roles, ['super_admin','librarian']);

if ($method === 'GET') {
    if ($isStaff) {
        $s = db()->query("SELECT b.*, bk.title, bk.author FROM borrowings b JOIN books bk ON bk.id = b.book_id ORDER BY b.issue_date DESC LIMIT 500");
    } else {
        $s = db()->prepare("SELECT b.*, bk.title, bk.author FROM borrowings b JOIN books bk ON bk.id = b.book_id WHERE b.user_id = ? ORDER BY b.issue_date DESC");
        $s->execute([$u['id']]);
    }
    json_out($s->fetchAll());
}

if (!$isStaff) json_out(['error' => 'Forbidden'], 403);
$in = json_input();
$id = $_GET['id'] ?? null;

if ($method === 'POST') {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $bookId = $in['book_id']; $userId = $in['user_id'];
        $due = $in['due_date'] ?? date('Y-m-d H:i:s', strtotime('+14 days'));
        $upd = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0");
        $upd->execute([$bookId]);
        if ($upd->rowCount() === 0) throw new RuntimeException('No copies available');
        $newId = uuid();
        $pdo->prepare("INSERT INTO borrowings (id,book_id,user_id,due_date,status) VALUES (?,?,?,?,'active')")
            ->execute([$newId, $bookId, $userId, $due]);
        $pdo->commit();
        json_out(['id' => $newId]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        json_out(['error' => $e->getMessage()], 400);
    }
}

if ($method === 'PUT' && $id) {
    // Return book
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $s = $pdo->prepare("SELECT book_id, status FROM borrowings WHERE id = ?");
        $s->execute([$id]);
        $row = $s->fetch();
        if (!$row) throw new RuntimeException('Not found');
        if ($row['status'] !== 'returned') {
            $pdo->prepare("UPDATE borrowings SET status='returned', return_date=NOW() WHERE id=?")->execute([$id]);
            $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?")->execute([$row['book_id']]);
        }
        $pdo->commit();
        json_out(['ok' => true]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        json_out(['error' => $e->getMessage()], 400);
    }
}
json_out(['error' => 'Bad request'], 400);
