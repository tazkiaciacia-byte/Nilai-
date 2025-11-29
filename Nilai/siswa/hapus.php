<?php
$nis = $_GET['nis'];
include_once("setting.php");

$sql = "DELETE FROM siswa WHERE nis='$nis'";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    header('location: ?m=jurusan&s=tampil');
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}