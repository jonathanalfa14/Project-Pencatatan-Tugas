<?php
include 'koneksi.php';

$subject = $_POST['subject'];
$task = $_POST['task'];
$due_date = $_POST['due_date'];
$status = $_POST['status'];

$query = "INSERT INTO tugas (subject, task, due_date, status) VALUES ('$subject', '$task', '$due_date', '$status')";
if (mysqli_query($conn, $query)) {
    header("Location: index.php?pesan=berhasil");
} else {
    header("Location: index.php?pesan=gagal");
}
exit;
?>
