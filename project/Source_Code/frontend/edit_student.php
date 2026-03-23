<?php require_once __DIR__ . '/../config/db.php';
$id = $_GET['id'] ?? null;
if (!$id) { die('Student ID missing.'); }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE students SET roll_no=?, full_name=?, email=?, phone=?, gender=?, date_of_birth=?, address=?, department_id=?, admission_year=? WHERE student_id=?');
    $stmt->execute([
        $_POST['roll_no'], $_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['gender'],
        $_POST['date_of_birth'], $_POST['address'], $_POST['department_id'], $_POST['admission_year'], $id
    ]);
    $message = 'Student updated successfully.';
}
$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id=?');
$stmt->execute([$id]);
$student = $stmt->fetch();
$departments = $pdo->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Student</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><nav><a href="view_students.php">Back to Students</a></nav><section class="panel"><h2>Edit Student</h2>
<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-grid">
<input name="roll_no" value="<?= htmlspecialchars($student['roll_no']) ?>" required>
<input name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>
<input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
<input name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
<select name="gender">
<?php foreach (['Male','Female','Other'] as $g): ?><option value="<?= $g ?>" <?= $student['gender']===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?>
</select>
<input type="date" name="date_of_birth" value="<?= htmlspecialchars($student['date_of_birth']) ?>">
<select name="department_id"><?php foreach ($departments as $dept): ?><option value="<?= $dept['department_id'] ?>" <?= (int)$student['department_id']===(int)$dept['department_id']?'selected':'' ?>><?= htmlspecialchars($dept['department_name']) ?></option><?php endforeach; ?></select>
<input type="number" name="admission_year" value="<?= htmlspecialchars($student['admission_year']) ?>" required>
<textarea name="address"><?= htmlspecialchars($student['address']) ?></textarea>
<button type="submit">Update Student</button>
</form></section></div></body></html>
