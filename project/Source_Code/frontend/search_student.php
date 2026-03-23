<?php require_once __DIR__ . '/../config/db.php';
$keyword = $_GET['keyword'] ?? '';
$results = [];
if ($keyword !== '') {
    $stmt = $pdo->prepare('SELECT s.roll_no, s.full_name, s.email, d.department_name FROM students s JOIN departments d ON s.department_id = d.department_id WHERE s.roll_no LIKE ? OR s.full_name LIKE ? ORDER BY s.full_name');
    $search = "%$keyword%";
    $stmt->execute([$search, $search]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Search Student</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><nav><a href="index.php">Home</a></nav><section class="panel"><h2>Search Student</h2>
<form method="get" class="search-row"><input name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Search by roll or name"><button type="submit">Search</button></form>
<?php if ($keyword !== ''): ?>
<table><thead><tr><th>Roll</th><th>Name</th><th>Email</th><th>Department</th></tr></thead><tbody>
<?php foreach ($results as $row): ?><tr><td><?= htmlspecialchars($row['roll_no']) ?></td><td><?= htmlspecialchars($row['full_name']) ?></td><td><?= htmlspecialchars($row['email']) ?></td><td><?= htmlspecialchars($row['department_name']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</section></div></body></html>
