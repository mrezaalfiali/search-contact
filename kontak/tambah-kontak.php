
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Kontak</title>
  <link rel="stylesheet" href="style.php">
</head>
<body>
      <header>
    <nav>
      <div class="container">
        <h1>KONTAK TELEPON</h1>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="cari-kontak.php">Cari Kontak</a></li>
          <li><a href="hapus-kontak.php">Hapus Kontak</a></li>
          <li><a href="daftar-kontak.php">Daftar Kontak</a></li>
        </ul>
      </div>
    </nav>
  </header>
  <div class="container">
    <h1>Tambah Kontak</h1>
    <form action="tambah-kontak.php" method="POST">
      <input type="text" name="nama" placeholder="Nama">
      <input type="text" name="telepon" placeholder="Telepon">
      <button type="submit">Tambah</button>
    </form>
  </div>
</body>
</html>
<!-- ... Bagian sebelumnya ... -->

<?php 
include "service/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon']; 

    // Pemeriksaan apakah nama kontak sudah ada
    $check_query = "SELECT * FROM tambah WHERE nama = '$nama'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Jika nama kontak sudah ada, tampilkan pesan error
        echo "<div class='container error-message'>Kontak dengan nama '$nama' sudah ada dalam database.</div>";
    } else {
        // Jika nama kontak belum ada, tambahkan ke database
        $query = "INSERT INTO tambah (nama, telepon) VALUES ('$nama', '$telepon')";
        mysqli_query($conn, $query);

        // Tampilkan pesan sukses
        echo "<div class='container success-message'>Kontak berhasil ditambahkan.</div>";
    }
}
?>

<!-- ... Bagian setelahnya ... -->

