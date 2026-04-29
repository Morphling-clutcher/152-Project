<?php
session_start();
require 'db_connect.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM student WHERE Student_ID = ?");
$stmt->execute([$id]);
$s = $stmt->fetch();
if (!$s) exit('Student not found');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE student
            SET First_Name = ?, Last_Name = ?, Birthdate = ?, Address = ?, Contact_Number = ?, PSA_Number = ?
            WHERE Student_ID = ?";
    $pdo->prepare($sql)->execute([
        $_POST['First_Name'], $_POST['Last_Name'], $_POST['Birthdate'],
        $_POST['Address'], $_POST['Contact_Number'], $_POST['PSA_Number'], $id
    ]);
    $_SESSION['success'] = 'Applicant updated successfully.';
    header('Location: results_view.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Applicant</title>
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
    <h1>Edit Applicant</h1>
    <form method="post">
        <label>First Name:
            <input type="text" name="First_Name" value="<?= htmlspecialchars($s['First_Name']) ?>" required>
        </label>
        <label>Last Name:
            <input type="text" name="Last_Name" value="<?= htmlspecialchars($s['Last_Name']) ?>" required>
        </label>
        <label>Birthdate:
            <input type="date" name="Birthdate" value="<?= $s['Birthdate'] ?>" required>
        </label>
        <label>Address:
            <input type="text" name="Address" value="<?= htmlspecialchars($s['Address']) ?>">
        </label>
        <label>Contact Number:
            <input type="text" name="Contact_Number" value="<?= htmlspecialchars($s['Contact_Number']) ?>">
        </label>
        <label>PSA Number:
            <input type="text" name="PSA_Number" value="<?= htmlspecialchars($s['PSA_Number']) ?>">
        </label>
        <button type="submit">Save Changes</button>
    </form>
    <p><a href="results_view.php">Back to list</a></p>
</div>
</body>
</html>