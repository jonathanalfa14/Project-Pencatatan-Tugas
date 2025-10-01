<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "DELETE FROM tugas WHERE id='$id'");

if ($query) {
    header("Location: index.php?pesan=hapus");
} else {
    header("Location: index.php?pesan=gagalhapus");
}
exit;
?>
