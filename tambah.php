<?php
include 'lib/db.php';

if (isset($_POST['simpan'])) {
  // Ambil data dari form
  $Nama = $_POST['Nama'];
  $Email = $_POST['Email'];

  // Simpan ke database
  $query = "INSERT INTO tb_user (Nama, Email) VALUES ('$Nama', '$Email')";
  $result = $mysqli->query($query);

  if ($result) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Gagal menyimpan data: " . $mysqli->error . "');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data User</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <form method="POST">
    <h2 align="center">Tambah Data User</h2>
    <input type="text" name="Nama" placeholder="Nama" required>
    <textarea name="Email" placeholder="Email" required></textarea>
    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php">← Kembali</a>
  </form>
</body>
</html>
