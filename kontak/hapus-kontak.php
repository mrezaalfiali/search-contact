<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hapus Kontak</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
  <header>
    <nav>
      <div class="container">
        <h1>KONTAK TELEPON</h1>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="tambah-kontak.php">Tambah Kontak</a></li>
          <li><a href="cari-kontak.php">Cari Kontak</a></li>
          <li><a href="daftar-kontak.php">Daftar Kontak</a></li>
        </ul>
      </div>
    </nav>
  </header>
  <div class="container">
    <h1>Hapus Kontak</h1>
    <form action="hapus-kontak.php" method="post">
      <label for="nama">Nama Kontak:</label>
      <input type="text" id="nama" name="nama" placeholder="Masukkan Nama Kontak" required>
      <button type="submit">Hapus</button>
    </form>
  </div>
</body>
</html>

<!-- ... Bagian sebelumnya ... -->

<?php
include "service/koneksi.php";

// Cek apakah form sudah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Ambil data dari form
  $nama = $_POST["nama"];

  // Periksa apakah kontak dengan nama yang dimasukkan ada di database
  $check_query = "SELECT * FROM tambah WHERE nama = '$nama'";
  $check_result = mysqli_query($conn, $check_query);

  if (mysqli_num_rows($check_result) > 0) {
    // Jika kontak ditemukan, lanjutkan dengan menghapus
    $query = "DELETE FROM tambah WHERE nama = '$nama'";
    mysqli_query($conn, $query);

    // Tampilkan pesan sukses
    echo "<div class='container success-message'>Kontak berhasil dihapus.</div>";
  } else {
    // Jika kontak tidak ditemukan, tampilkan pesan error
    echo "<div class='container error-message'>Kontak dengan nama '$nama' tidak ditemukan.</div>";
  }
}
?>

<!-- ... Bagian setelahnya ... -->

