<?php require_once __DIR__ . '/../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO results (student_id, course_id, semester, marks, grade, published_on) VALUES (?, ?, ?, ?, ?, ?)');
    try {
        $stmt->execute([$_POST['student_id'], $_POST['course_id'], $_POST['semester'], $_POST['marks'], $_POST['grade'], $_POST['published_on']]);
        $message = 'Result saved successfully.';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
$students = $pdo->query('SELECT student_id, full_name, roll_no FROM students ORDER BY full_name')->fetchAll();
$courses = $pdo->query('SELECT course_id, course_name, course_code FROM courses ORDER BY course_name')->fetchAll();
$results = $pdo->query('SELECT r.result_id, s.full_name, c.course_name, r.semester, r.marks, r.grade FROM results r JOIN students s ON r.student_id=s.student_id JOIN courses c ON r.course_id=c.course_id ORDER BY r.result_id DESC')->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Results</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><nav><a href="index.php">Home</a><a href="view_students.php">View Students</a></nav><section class="panel"><h2>Manage Results</h2>
<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="form-grid">
<select name="student_id" required><?php foreach ($students as $s): ?><option value="<?= $s['student_id'] ?>"><?= htmlspecialchars($s['full_name'].' ('.$s['roll_no'].')') ?></option><?php endforeach; ?></select>
<select name="course_id" required><?php foreach ($courses as $c): ?><option value="<?= $c['course_id'] ?>"><?= htmlspecialchars($c['course_code'].' - '.$c['course_name']) ?></option><?php endforeach; ?></select>
<input name="semester" placeholder="Semester" required>
<input type="number" step="0.01" name="marks" placeholder="Marks" required>
<input name="grade" placeholder="Grade" required>
<input type="date" name="published_on" required>
<button type="submit">Save Result</button>
</form>
<h3>Existing Results</h3>
<table><thead><tr><th>ID</th><th>Student</th><th>Course</th><th>Semester</th><th>Marks</th><th>Grade</th></tr></thead><tbody>
<?php foreach ($results as $r): ?><tr><td><?= $r['result_id'] ?></td><td><?= htmlspecialchars($r['full_name']) ?></td><td><?= htmlspecialchars($r['course_name']) ?></td><td><?= htmlspecialchars($r['semester']) ?></td><td><?= htmlspecialchars($r['marks']) ?></td><td><?= htmlspecialchars($r['grade']) ?></td></tr><?php endforeach; ?>
</tbody></table>
</section></div></body></html>
