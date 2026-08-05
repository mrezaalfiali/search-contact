<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cari Kontak</title>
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
          <li><a href="hapus-kontak.php">Hapus Kontak</a></li>
          <li><a href="daftar-kontak.php">Daftar Kontak</a></li>
        </ul>
      </div>
    </nav>
  </header>
  <div class="container">
    <h1>Cari Kontak</h1>
    <form action="cari-kontak.php" method="post">
      <input type="text" name="nama" placeholder="Nama">
      <button type="submit">Cari</button>
    </form>

    <!-- Tampilkan hasil pencarian -->
<div class="search-results">
  <?php
  include "service/koneksi.php";

  // Cek apakah form sudah dikirim dan nama tidak kosong
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nama"])) {
    // Ambil data dari form
    $nama = $_POST["nama"];

    // Pemeriksaan apakah nama tidak kosong
    if (!empty($nama)) {
      // Cari kontak di database
      $query = "SELECT * FROM tambah WHERE nama LIKE '%$nama%'";
      $result = mysqli_query($conn, $query);

      // Pemeriksaan jumlah baris hasil pencarian
      $num_rows = mysqli_num_rows($result);

      // Tampilkan hasil pencarian atau pesan jika tidak ada
      if ($num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>Nama</th><th>Telepon</th></tr></thead>";
        echo "<tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>";
          echo "<td>{$row['nama']}</td>";
          echo "<td>{$row['telepon']}</td>";
          echo "</tr>";
        }
        echo "</tbody></table>";
      } else {
        // Jika tidak ada hasil pencarian
        echo "<p>Kontak dengan nama '$nama' tidak ditemukan.</p>";
      }
    } else {
      // Jika nama kosong
      echo "<p>Masukkan nama untuk melakukan pencarian.</p>";
    }
  }
  ?>
</div>
  </div>
</body>
</html>
