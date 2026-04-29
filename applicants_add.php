<?php
require 'db_connect.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        # 1. insert student
        $stmt = $pdo->prepare("INSERT INTO student (First_Name, Last_Name, Birthdate, Address, Contact_Number, PSA_Number)
                               VALUES (?,?,?,?,?,?)");
        $stmt->execute([
            $_POST['First_Name'],
            $_POST['Last_Name'],
            $_POST['Birthdate'],
            $_POST['Address'],
            $_POST['Contact_Number'],
            $_POST['PSA_Number']
        ]);
        $studentId = $pdo->lastInsertId();

        # 2. insert blank SASE result (triggers recommendation)
        $stmt = $pdo->prepare("INSERT INTO sase_result
                              (Student_ID, Score_Aptitude, Score_Science, Score_Math, Score_English, Total_Score, Percentile_Rank)
                               VALUES (?,0,0,0,0,0,0)");
        $stmt->execute([$studentId]);

        $pdo->commit();
        $msg = '<p class="ok">Applicant registered. <a href="results_input.php">Add scores now</a></p>';
    } catch (Throwable $e) {
        $pdo->rollBack();
        $msg = '<p class="err">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register Applicant</title>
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
    <h1>Register New Applicant</h1>
    <?= $msg ?>
    <form method="post" autocomplete="off">
        <label>First Name:
            <input type="text" name="First_Name" required>
        </label>
        <label>Last Name:
            <input type="text" name="Last_Name" required>
        </label>
        <label>Birthdate:
            <input type="date" name="Birthdate" required>
        </label>
        <label>Address:
            <input type="text" name="Address">
        </label>
        <label>Contact Number:
            <input type="text" name="Contact_Number">
        </label>
        <label>PSA Number:
            <input type="text" name="PSA_Number">
        </label>
        <button type="submit">Save Applicant</button>
    </form>
    <p><a href="index.php">Back to home</a></p>
</div>
</body>
</html>