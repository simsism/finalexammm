<?php
require 'mydb.php';

$student_id = $_POST['student_id'] ?? null;
$student_name = $_POST['student_name'];
$gender = $_POST['gender'];
$university_id = $_POST['stu_university_id'];
$faculty_id = $_POST['stu_faculty_id'];
$province_id = $_POST['stu_province_id'];

if ($student_id) {
    // Update
    $stmt = $pdo->prepare("UPDATE student SET 
        student_name = ?, 
        gender = ?, 
        stu_university_id = ?, 
        stu_faculty_id = ?, 
        stu_province_id = ? 
        WHERE student_id = ?");
    $stmt->execute([
        $student_name,
        $gender,
        $university_id,
        $faculty_id,
        $province_id,
        $student_id
    ]);
} else {
    // Insert
    $stmt = $pdo->prepare("INSERT INTO student 
        (student_name, gender, stu_university_id, stu_faculty_id, stu_province_id)
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $student_name,
        $gender,
        $university_id,
        $faculty_id,
        $province_id
    ]);
}

header("Location: index.php");
exit;
?>
