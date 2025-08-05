<?php
require 'mydb.php';

$universities = $pdo->query("SELECT * FROM university")->fetchAll();
$faculties = $pdo->query("SELECT * FROM faculty")->fetchAll();
$provinces = $pdo->query("SELECT * FROM province")->fetchAll();

$student = null;
$isUpdate = false;

if (isset($_GET['id'])) {
    $isUpdate = true;
    $stmt = $pdo->prepare("SELECT * FROM student WHERE student_id = ?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2><?= $isUpdate ? "Update Student" : "Add Student" ?></h2>

<form action="student-addupdate.php" method="post">
    <?php if ($isUpdate): ?>
        <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
    <?php endif; ?>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><label for="student_name">Student Name:</label></td>
            <td><input type="text" name="student_name" id="student_name" value="<?= $student['student_name'] ?? '' ?>" required></td>
        </tr>
        <tr>
            <td><label for="gender">Gender:</label></td>
            <td>
                <select name="gender" id="gender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male" <?= (isset($student['gender']) && $student['gender'] === 'Male') ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= (isset($student['gender']) && $student['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="stu_university_id">University:</label></td>
            <td>
                <select name="stu_university_id" id="stu_university_id" required>
                    <option value="">-- Select University --</option>
                    <?php foreach ($universities as $u): ?>
                        <option value="<?= $u['university_id'] ?>" <?= (isset($student['stu_university_id']) && $student['stu_university_id'] == $u['university_id']) ? 'selected' : '' ?>>
                            <?= $u['university_name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="stu_faculty_id">Faculty:</label></td>
            <td>
                <select name="stu_faculty_id" id="stu_faculty_id" required>
                    <option value="">-- Select Faculty --</option>
                    <?php foreach ($faculties as $f): ?>
                        <option value="<?= $f['faculty_id'] ?>" <?= (isset($student['stu_faculty_id']) && $student['stu_faculty_id'] == $f['faculty_id']) ? 'selected' : '' ?>>
                            <?= $f['faculty_name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="stu_province_id">Province:</label></td>
            <td>
                <select name="stu_province_id" id="stu_province_id" required>
                    <option value="">-- Select Province --</option>
                    <?php foreach ($provinces as $p): ?>
                        <option value="<?= $p['province_id'] ?>" <?= (isset($student['stu_province_id']) && $student['stu_province_id'] == $p['province_id']) ? 'selected' : '' ?>>
                            <?= $p['province_name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <button type="submit"><?= $isUpdate ? "Update" : "Add" ?> Student</button>
            </td>
        </tr>
    </table>
</form>

<a href="index.php">← Back to List</a>
