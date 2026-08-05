<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Kontak</title>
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
          <li><a href="hapus-kontak.php">Hapus Kontak</a></li>
        </ul>
      </div>
    </nav>
  </header>
  <div class="container">
    <h1>Daftar Kontak</h1>
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Telepon</th>
        </tr>
      </thead>
      <tbody>
        <?php

        
        include "service/koneksi.php";

        // Query database untuk mengambil daftar kontak
        $query = "SELECT * FROM tambah";
        $result = mysqli_query($conn, $query);

        // Tampilkan daftar kontak
        if ($result) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['telepon']}</td>";
            echo "</tr>";
          }
        } else {
          echo "Tidak ada kontak";
        }
        ?>
      
