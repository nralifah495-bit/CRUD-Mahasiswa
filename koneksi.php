<?php
$host = "sql105.infinityfree.com";
$user = "if0_42283286";
$pass = "nralifah.495082221261006";
$db   = "if0_42283286_mahasiswa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>