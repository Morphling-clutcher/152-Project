<?php
require 'db_connect.php';
$studentId = (int)($_GET['id'] ?? 0);

/* pull the pre-computed recommendations (≥ 70 %) */
$stmt = $pdo->prepare(
    "SELECT c.Course_Name, cr.Match_Score
     FROM course_recommendation cr
     JOIN course c ON c.Course_ID = cr.Course_ID
     WHERE cr.Student_ID = ?
     ORDER BY cr.Match_Score DESC");
$stmt->execute([$studentId]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Course Recommendations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
  <div class="top-bar">
    <div class="logo">SASE <span>Admission</span></div>
    <div class="hamburger" id="hb">
      <span></span><span></span><span></span>
    </div>
    <nav>
      <ul id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="applicants_add.php">Register</a></li>
        <li><a href="results_input.php">Update Scores</a></li>
        <li><a href="results_view.php">View All</a></li>
      </ul>
    </nav>
  </div>
</header>
<script>
  document.getElementById('hb').onclick = () =>
    document.getElementById('navLinks').classList.toggle('show');
</script>
<div class="wrap">
    <h1>Recommended Courses</h1>
    <p><a href="results_view.php">Back to list</a></p>

    <?php if ($rows): ?>
    <table>
        <thead><tr><th>Course</th><th>Match Score (%)</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['Course_Name']) ?></td>
            <td><?= number_format($r['Match_Score'], 1) ?> %</td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p class="err">No courses qualify for this applicant (score < 70 % or minimums not met).</p>
    <?php endif; ?>
</div>
</body>
</html>