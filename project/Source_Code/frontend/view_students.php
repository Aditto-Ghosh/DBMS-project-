<?php require_once __DIR__ . '/../config/db.php';
$students = $pdo->query('SELECT s.student_id, s.roll_no, s.full_name, s.email, d.department_name, s.admission_year FROM students s JOIN departments d ON s.department_id = d.department_id ORDER BY s.student_id DESC')->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Students</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><nav><a href="index.php">Home</a><a href="add_student.php">Add Student</a></nav>
<section class="panel"><h2>All Students</h2>
<table><thead><tr><th>ID</th><th>Roll</th><th>Name</th><th>Email</th><th>Department</th><th>Year</th><th>Action</th></tr></thead><tbody>
<?php foreach ($students as $student): ?>
<tr>
<td><?= $student['student_id'] ?></td>
<td><?= htmlspecialchars($student['roll_no']) ?></td>
<td><?= htmlspecialchars($student['full_name']) ?></td>
<td><?= htmlspecialchars($student['email']) ?></td>
<td><?= htmlspecialchars($student['department_name']) ?></td>
<td><?= htmlspecialchars($student['admission_year']) ?></td>
<td><a href="edit_student.php?id=<?= $student['student_id'] ?>">Edit</a> | <a href="delete_student.php?id=<?= $student['student_id'] ?>" onclick="return confirm('Delete this student?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></section></div></body></html>
