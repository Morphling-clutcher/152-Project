<?php
session_start();
require 'db_connect.php';

$student = null;
$msg = '';

/* ----- search ----- */
if (isset($_POST['search'])) {
    $key = $_POST['key'];
    $stmt = $pdo->prepare("SELECT * FROM student
                           WHERE Student_ID = ? OR Contact_Number = ? OR Last_Name LIKE ?");
    $stmt->execute([$key, $key, "%$key%"]);
    $students = $stmt->fetchAll();
    if (empty($students)) {
        $msg = '<p class="err">Student not found.</p>';
    } elseif (count($students) === 1) {
        $student = $students[0];
    } else {
        $msg = '<p class="ok">Multiple students found:</p><ul class="student-list">';
        foreach ($students as $s) {
            $msg .= '<li><a href="results_input.php?sid=' . $s['Student_ID'] . '">' . htmlspecialchars($s['First_Name'] . ' ' . $s['Last_Name']) . ' (ID: ' . $s['Student_ID'] . ', Contact: ' . htmlspecialchars($s['Contact_Number']) . ')</a></li>';
        }
        $msg .= '</ul>';
    }
}

// Handle student selection from multiple list
if (isset($_GET['sid'])) {
    $sid = (int)$_GET['sid'];
    $stmt = $pdo->prepare("SELECT * FROM student WHERE Student_ID = ?");
    $stmt->execute([$sid]);
    $student = $stmt->fetch();
    if (!$student) $msg = '<p class="err">Student not found.</p>';
}

/* ----- update SASE ----- */
if (isset($_POST['save'])) {
    $studentId = (int)($_POST['Student_ID'] ?? 0);
    if ($studentId === 0) {
        $msg = '<p class="err">Invalid student ID.</p>';
    } else {
        $apt  = (int)$_POST['Score_Aptitude'];
        $sci  = (int)$_POST['Score_Science'];
        $math = (int)$_POST['Score_Math'];
        $eng  = (int)$_POST['Score_English'];
        
        // Validate score ranges
        if ($apt < 0 || $apt > 30 || $sci < 0 || $sci > 30 || $math < 0 || $math > 40 || $eng < 0 || $eng > 80) {
            $msg = '<p class="err">Invalid score values. Max: Aptitude 30, Science 30, Math 40, English 80.</p>';
        } else {
            $tot  = $apt + $sci + $math + $eng;
            
            // Update SASE result
            $stmt = $pdo->prepare("UPDATE sase_result 
                                   SET Score_Aptitude = ?, Score_Science = ?, Score_Math = ?, Score_English = ?, Total_Score = ?
                                   WHERE Student_ID = ?");
            $stmt->execute([$apt, $sci, $math, $eng, $tot, $studentId]);
            
            // Trigger will automatically regenerate recommendations
            $_SESSION['success'] = 'Scores saved successfully. Recommendations updated.';
            header('Location: results_view.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update SASE Result</title>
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
    <h1>Input / Update SASE Result</h1>
    <p><a href="index.php">Home</a> | <a href="results_view.php">View All</a></p>

    <form method="post" class="inline">
        <input type="text" name="key" placeholder="Student ID / Contact / Last Name" required>
        <button name="search">Search</button>
    </form>
    <?= $msg ?>

    <?php if ($student):
          /* fetch current scores */  ?>
    <?php
        $sase = $pdo->prepare("SELECT * FROM sase_result WHERE Student_ID = ?");
        $sase->execute([$student['Student_ID']]);
        $sc = $sase->fetch();
    ?>
    <h2>Student: <?= htmlspecialchars($student['First_Name'].' '.$student['Last_Name']) ?></h2>
    <form method="post">
        <input type="hidden" name="Student_ID" value="<?= $student['Student_ID'] ?>">
        <label>Aptitude (0-30):
            <input type="number" min="0" max="30" name="Score_Aptitude" value="<?= $sc['Score_Aptitude'] ?>" required>
        </label>
        <label>Science (0-30):
            <input type="number" min="0" max="30" name="Score_Science" value="<?= $sc['Score_Science'] ?>" required>
        </label>
        <label>Math (0-40):
            <input type="number" min="0" max="40" name="Score_Math" value="<?= $sc['Score_Math'] ?>" required>
        </label>
        <label>English (0-80):
            <input type="number" min="0" max="80" name="Score_English" value="<?= $sc['Score_English'] ?>" required>
        </label>
        <button name="save">Save Scores</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>