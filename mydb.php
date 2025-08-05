<?php
$host = "localhost";
$user = "root";
$pass = ""; // Change this if your MySQL has a password
$dbname = "university_db"; // ✅ CHANGED from student_db to university_db

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
