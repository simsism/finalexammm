<?php
require 'mydb.php';

$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['confirm'] === 'Yes' && $id) {
        $stmt = $pdo->prepare("DELETE FROM student WHERE student_id = ?");
        $stmt->execute([$id]);
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Confirmation</title>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
    // SweetAlert2 confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form to submit POST
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'confirm';
            input.value = 'Yes';

            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        } else {
            // Cancel and redirect back
            window.location.href = 'index.php';
        }
    });
</script>
</body>
</html>
