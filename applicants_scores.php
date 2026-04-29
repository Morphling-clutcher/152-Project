<?php
require 'db_connect.php';
$id = (int)($_GET['id'] ?? 0);

/* ---------- applicant scores ---------- */
$stmt = $pdo->prepare(
    "SELECT s.Student_ID, s.First_Name, s.Last_Name,
            r.Score_Aptitude, r.Score_Science, r.Score_Math, r.Score_English
     FROM student s
     JOIN sase_result r ON s.Student_ID = r.Student_ID
     WHERE s.Student_ID = ?");
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app) exit('Applicant not found');

/* ---------- official qualified courses ---------- */
$sql = "SELECT c.Course_Name,
               cr.Min_Aptitude, cr.Min_Science, cr.Min_Math, cr.Min_English
        FROM course c
        JOIN course_requirement cr ON c.Course_ID = cr.Course_ID
        WHERE cr.Min_Aptitude  <= ?
          AND cr.Min_Science   <= ?
          AND cr.Min_Math      <= ?
          AND cr.Min_English   <= ?
        ORDER BY c.Course_Name";
$stmt = $pdo->prepare($sql);
$stmt->execute([$app['Score_Aptitude'], $app['Score_Science'], $app['Score_Math'], $app['Score_English']]);
$qualified = $stmt->fetchAll();

/* ---------- subject-strength flags ---------- */
$strength = [
    'Math'     => $app['Score_Math']      >= 25,
    'Science'  => $app['Score_Science']   >= 28,
    'English'  => $app['Score_English']   >= 60,
    'Aptitude' => $app['Score_Aptitude']  >= 22
];

/* ---------- course → best-fit subject map ---------- */
$subjectCourse = [
    'Math' => ['BS Civil Engineering','BS Mechanical Engineering','BS Electrical Engineering','BS Computer Engineering','BS Data Science','BS Information Technology'],
    'Science'=> ['BS Nursing','BS Biology','BS Pharmacy','BS Medical Technology','BS Public Health'],
    'English'=> ['BA Communication','BS Education Major in English','BA Journalism','BS Legal Management','BA Political Science'],
    'Aptitude'=> ['BS Accountancy','BS Business Administration','BS Entrepreneurship','BS Tourism Management','BS Hospitality Management']
];
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>SASE Strength-Based Recommendations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .card{background:#fff;padding:25px;border-radius:6px;box-shadow:0 2px 5px rgba(0,0,0,.1);margin-bottom:20px}
        .badge{display:inline-block;padding:4px 8px;border-radius:4px;font-size:12px;margin-left:6px;font-weight:600}
        .math {background:#ffe066;color:#332b00}
        .sci  {background:#a8e6cf;color:#064e3b}
        .eng  {background:#ffd3b6;color:#7c2d12}
        .apt  {background:#c7ceea;color:#2d2d44}
        table{width:100%}
        th,td{padding:10px;border-bottom:1px solid #e5e7eb}
        th{background:var(--primary);color:#fff}
        ul{list-style:none;padding-left:0}
        ul li{padding:6px 0}
    </style>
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
    <h1>Score Breakdown & Strength-Based Recommendations</h1>
    <h2><?= htmlspecialchars($app['First_Name'].' '.$app['Last_Name']) ?></h2>

    <!--  SCORE CARD  -->
    <div class="card">
        <table>
            <thead>
            <tr><th>Subject</th><th>Score</th><th>Strength Threshold</th><th>Status</th></tr>
            </thead>
            <tbody>
            <tr>
                <td>Mathematics</td><td><?= $app['Score_Math'] ?> / 40</td><td>≥ 25</td>
                <td><?= $strength['Math'] ? '<span class="badge math">Strong</span>' : '<span class="badge">Average</span>' ?></td>
            </tr>
            <tr>
                <td>Science</td><td><?= $app['Score_Science'] ?> / 30</td><td>≥ 28</td>
                <td><?= $strength['Science'] ? '<span class="badge sci">Strong</span>' : '<span class="badge">Average</span>' ?></td>
            </tr>
            <tr>
                <td>English</td><td><?= $app['Score_English'] ?> / 80</td><td>≥ 60</td>
                <td><?= $strength['English'] ? '<span class="badge eng">Strong</span>' : '<span class="badge">Average</span>' ?></td>
            </tr>
            <tr>
                <td>Aptitude</td><td><?= $app['Score_Aptitude'] ?> / 30</td><td>≥ 22</td>
                <td><?= $strength['Aptitude'] ? '<span class="badge apt">Strong</span>' : '<span class="badge">Average</span>' ?></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!--  COURSES THAT BENEFIT FROM EACH STRENGTH  -->
    <div class="card">
        <h2>Recommended by Subject Strength</h2>
        <?php foreach ($strength as $subj => $isStrong): ?>
            <?php if ($isStrong): ?>
            <h3><?= $subj ?> Excellence</h3>
            <ul>
                <?php foreach ($subjectCourse[$subj] as $course): ?>
                    <li><?= $course ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!--  OFFICIAL QUALIFIED COURSES (minima met)  -->
    <div class="card">
        <h2>Officially Qualified Courses <small>(all minimum requirements satisfied)</small></h2>
        <?php if ($qualified): ?>
        <ul>
            <?php foreach ($qualified as $c): ?>
            <li><strong><?= $c['Course_Name'] ?></strong>
                <br><small>Required: Apt <?= $c['Min_Aptitude'] ?> |
                            Sci <?= $c['Min_Science'] ?> |
                            Math <?= $c['Min_Math'] ?> |
                            Eng <?= $c['Min_English'] ?></small>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p class="err">No courses qualify with current scores.</p>
        <?php endif; ?>
    </div>

    <p><a href="results_view.php">← Back to applicant list</a></p>
</div>
</body>
</html>