<?php
session_start();
require 'db_connect.php';

$msg = '';
if (isset($_SESSION['success'])) {
    $msg = '<p class="ok">' . htmlspecialchars($_SESSION['success']) . '</p>';
    unset($_SESSION['success']);
}

/* ---- delete ---- */
if (isset($_GET['del'])) {
    $stmt = $pdo->prepare("DELETE FROM student WHERE Student_ID = ?");
    $stmt->execute([$_GET['del']]);
    $_SESSION['success'] = 'Applicant deleted successfully.';
    header('Location: results_view.php');
    exit;
}

/* ---- sorting ---- */
$sort  = in_array(($_GET['sort'] ?? ''), ['Total_Score','Percentile_Rank']) ? $_GET['sort'] : 'Student_ID';
$order = ($_GET['order'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
$flip  = $order === 'asc' ? 'desc' : 'asc';

$orderByColumn = match($sort) {
    'Total_Score' => 'r.Total_Score',
    'Percentile_Rank' => 'r.Percentile_Rank',
    default => 's.Student_ID'
};

$sql = "SELECT @row:=@row+1 AS row_num,
                s.Student_ID, s.First_Name, s.Last_Name,
                r.Total_Score, r.Percentile_Rank,
                (SELECT c.Course_Name
                 FROM course_recommendation rec
                 JOIN course c ON c.Course_ID = rec.Course_ID
                 WHERE rec.Student_ID = s.Student_ID
                 ORDER BY rec.Match_Score DESC
                 LIMIT 1) AS Course_Name
         FROM (SELECT @row:=0) r_init,
              student s
         LEFT JOIN sase_result r ON s.Student_ID = r.Student_ID
         ORDER BY $orderByColumn $order";
$rows = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Applicants & Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div class="top-bar">
    <div class="logo">SASE <span>Admission</span></div>
    <div class="hamburger" id="hb"><span></span><span></span><span></span></div>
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
  document.getElementById('hb').onclick=()=>document.getElementById('navLinks').classList.toggle('show');
</script>

<div class="wrap">
    <h1>Applicants & SASE Results</h1>
    <?= $msg ?>
    <p><a href="index.php">Home</a></p>

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Total</th>
            <th><a href="?sort=Total_Score&order=<?= $flip ?>">Score <?= ($sort==='Total_Score')?($order==='asc'?'▲':'▼'):'' ?></a></th>
            <th><a href="?sort=Percentile_Rank&order=<?= $flip ?>">Percentile <?= ($sort==='Percentile_Rank')?($order==='asc'?'▲':'▼'):'' ?></a></th>
            <th class="actions">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= $r['row_num'] ?></td>
            <td><?= $r['Student_ID'] ?></td>
            <td><?= htmlspecialchars($r['First_Name'].' '.$r['Last_Name']) ?></td>
            <td><?= $r['Course_Name'] ?: '—' ?></td>
            <td><?= $r['Total_Score'] ?? '—' ?></td>
            <td><?= $r['Percentile_Rank'] ? number_format($r['Percentile_Rank'],1).'%' : '—' ?></td>
            <td class="actions">
                <a class="btn-sm" href="applicants_edit.php?id=<?= $r['Student_ID'] ?>">Edit</a>
                <a class="btn-sm btn-del" href="?del=<?= $r['Student_ID'] ?>" onclick="return confirm('Delete this applicant?')">Delete</a>
                <a class="btn-sm btn-view" href="applicants_scores.php?id=<?= $r['Student_ID'] ?>">Scores</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
