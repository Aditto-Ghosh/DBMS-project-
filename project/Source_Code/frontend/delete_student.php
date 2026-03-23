<?php
require_once __DIR__ . '/../config/db.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE student_id = ?');
    $stmt->execute([$id]);
}
header('Location: view_students.php');
exit;
?>
