<?php require_once __DIR__ . '/../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO students (roll_no, full_name, email, phone, gender, date_of_birth, address, department_id, admission_year) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    try {
        $stmt->execute([
            $_POST['roll_no'], $_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['gender'],
            $_POST['date_of_birth'], $_POST['address'], $_POST['department_id'], $_POST['admission_year']
        ]);
        $message = 'Student added successfully.';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
$departments = $pdo->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><nav><a href="index.php">Home</a><a href="view_students.php">View Students</a></nav>
<section class="panel"><h2>Add Student</h2>
<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-grid">
<input name="roll_no" placeholder="Roll Number" required>
<input name="full_name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input name="phone" placeholder="Phone">
<select name="gender"><option>Male</option><option>Female</option><option>Other</option></select>
<input type="date" name="date_of_birth">
<select name="department_id" required>
<?php foreach ($departments as $dept): ?>
<option value="<?= $dept['department_id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
<?php endforeach; ?>
</select>
<input type="number" name="admission_year" placeholder="Admission Year" required>
<textarea name="address" placeholder="Address"></textarea>
<button type="submit">Save Student</button>
</form></section></div></body></html>
