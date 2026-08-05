<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "kontak";

$conn = mysqli_connect($hostname, $username, $password, $database_name);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
  }

?>
