<?php require 'db_connect.php';
/* =====  quick counters for dashboard cards  ===== */
$applicants   = $pdo->query("SELECT COUNT(*) FROM student")->fetchColumn();
$withScores   = $pdo->query("SELECT COUNT(*) FROM sase_result WHERE Total_Score > 0")->fetchColumn();
$recommended  = $pdo->query("SELECT COUNT(DISTINCT Student_ID) FROM course_recommendation")->fetchColumn();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SASE Admission - Home</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* =====  HERO  ===== */
        .hero{
            background:linear-gradient(135deg, var(--primary) 0%, #002244 100%);
            color:#fff; text-align:center; padding:80px 20px 60px;
            border-radius:0 0 30px 30px; margin-bottom:40px;
        }
        .hero h1{font-size:2.8rem; margin-bottom:10px}
        .hero p{font-size:1.2rem; opacity:.9; margin-bottom:30px}
        .hero .btn{background:var(--accent); color:var(--dark); padding:12px 28px; font-size:1rem}

        /* =====  CARDS  ===== */
        .cards{display:flex; gap:25px; justify-content:center; flex-wrap:wrap}
        .card{
            background:#fff; width:260px; padding:30px; border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,.08); text-align:center; transition:.3s
        }
        .card:hover{transform:translateY(-5px)}
        .card .num{font-size:2.4rem; font-weight:700; color:var(--primary); margin-bottom:10px}
        .card .label{color:#555; font-size:1rem}

        /* =====  FEATURE STRIP  ===== */
        .features{background:var(--light); padding:50px 20px; border-radius:20px; margin-top:40px}
        .features h2{text-align:center; margin-bottom:30px; color:var(--primary)}
        .grid{display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:25px}
        .feature{background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.06)}
        .feature h3{margin-top:0; color:#003366}
    </style>
</head>
<body>
<!-- =====  UNIVERSITY HEADER  ===== -->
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

<!-- =====  WELCOME HERO  ===== -->
<div class="hero">
    <h1>Welcome to SASE Admission Portal</h1>
    <p>Your first step towards a brighter academic future at our university.<br>Fast, fair, and transparent admission process.</p>
    <a href="applicants_add.php" class="btn">Start Your Registration</a>
</div>

<div class="wrap">
    <!-- =====  QUICK STATS  ===== -->
    <div class="cards">
        <div class="card">
            <div class="num"><?= number_format($applicants) ?></div>
            <div class="label">Total Applicants</div>
        </div>
        <div class="card">
            <div class="num"><?= number_format($withScores) ?></div>
            <div class="label">SASE Completed</div>
        </div>
        <div class="card">
            <div class="num"><?= number_format($recommended) ?></div>
            <div class="label">With Recommendations</div>
        </div>
    </div>

    <!-- =====  FEATURES  ===== -->
    <div class="features">
        <h2>Why Choose Our System?</h2>
        <div class="grid">
            <div class="feature">
                <h3>🎯 Fair & Transparent</h3>
                <p>Automated SASE scoring and course matching based on your strengths.</p>
            </div>
            <div class="feature">
                <h3>⚡ Fast Processing</h3>
                <p>Get your results and recommended courses in minutes, not days.</p>
            </div>
            <div class="feature">
                <h3>📱 Mobile Friendly</h3>
                <p>Access the portal anywhere, anytime, on any device.</p>
            </div>
            <div class="feature">
                <h3>🔒 Secure & Private</h3>
                <p>Your data is encrypted and handled with utmost confidentiality.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>