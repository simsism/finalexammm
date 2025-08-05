<?php
require 'mydb.php';

// Get all students
$sql = "SELECT
            s.student_id,
            s.student_name,
            s.gender,
            u.university_name,
            f.faculty_name,
            p.province_name
        FROM student s
        JOIN university u ON s.stu_university_id = u.university_id
        JOIN faculty f ON s.stu_faculty_id = f.faculty_id
        JOIN province p ON s.stu_province_id = p.province_id";
$students = $pdo->query($sql)->fetchAll();

// Get selected student info if ID is set
$selectedStudent = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare($sql . " WHERE s.student_id = ?");
    $stmt->execute([$_GET['id']]);
    $selectedStudent = $stmt->fetch();
}
?>

<h2>Student List</h2>
<a href="student-form.php">➕ Add New Student</a>

<?php if ($selectedStudent): ?>
    <h3 style="margin-top: 30px; color: darkblue;">👤 Student Detail: <?= $selectedStudent['student_name'] ?></h3>
    <table border="1" cellpadding="5" style="margin-bottom: 20px;">
        <tr>
            <th>Gender</th>
            <td><?= $selectedStudent['gender'] ?></td>
        </tr>
        <tr>
            <th>University</th>
            <td><?= $selectedStudent['university_name'] ?></td>
        </tr>
        <tr>
            <th>Faculty</th>
            <td><?= $selectedStudent['faculty_name'] ?></td>
        </tr>
        <tr>
            <th>Province</th>
            <td><?= $selectedStudent['province_name'] ?></td>
        </tr>
    </table>
<?php endif; ?>

<table border="1" cellpadding="5">
    <tr>
        <th>Student ID</th>
        <th>Student Name</th>
        <th>Gender</th>
        <th>University</th>
        <th>Faculty</th>
        <th>Province</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $row): ?>
    <tr>
        <td><a href="index.php?id=<?= $row['student_id'] ?>"><?= $row['student_id'] ?></a></td>
        <td><?= $row['student_name'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= $row['university_name'] ?></td>
        <td><?= $row['faculty_name'] ?></td>
        <td><?= $row['province_name'] ?></td>
        <td>
            <a href="student-form.php?id=<?= $row['student_id'] ?>">Edit</a> |
            <a href="student-delete.php?id=<?= $row['student_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
