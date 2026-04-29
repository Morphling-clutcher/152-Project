<?php
/*  Hook into the *existing* database you already imported  */
$host = 'localhost';
$db   = 'student admission & course recommendation db'; // exact name from your dump
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('DB connection failed: ' . $e->getMessage());
}

/*  quick course dropdown  */
function courseOptions(PDO $pdo, $selected = null)
{
    $html = '';
    foreach ($pdo->query("SELECT Course_ID, Course_Name FROM course ORDER BY Course_Name") as $row) {
        $sel = ((int)$selected === (int)$row['Course_ID']) ? 'selected' : '';
        $html .= "<option value='{$row['Course_ID']}' $sel>{$row['Course_Name']}</option>";
    }
    return $html;
}