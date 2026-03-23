<?php require_once __DIR__ . '/../config/db.php';
$studentCount = $pdo->query('SELECT COUNT(*) AS total FROM students')->fetch()['total'];
$courseCount = $pdo->query('SELECT COUNT(*) AS total FROM courses')->fetch()['total'];
$resultCount = $pdo->query('SELECT COUNT(*) AS total FROM results')->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Information Management System</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Student Information Management System</h1>
    <p>DBMS project dashboard</p>
  </header>
  <nav>
    <a href="index.php">Home</a>
    <a href="add_student.php">Add Student</a>
    <a href="view_students.php">View Students</a>
    <a href="search_student.php">Search</a>
    <a href="manage_results.php">Results</a>
  </nav>

  <section class="cards">
    <div class="card"><h3>Students</h3><p><?= htmlspecialchars($studentCount) ?></p></div>
    <div class="card"><h3>Courses</h3><p><?= htmlspecialchars($courseCount) ?></p></div>
    <div class="card"><h3>Results</h3><p><?= htmlspecialchars($resultCount) ?></p></div>
  </section>

  <section class="panel">
    <h2>Project Modules</h2>
    <ul>
      <li>Student registration and profile management</li>
      <li>Course and department mapping</li>
      <li>Enrollment and results management</li>
      <li>Search and report view</li>
    </ul>
  </section>
</div>
</body>
</html>
