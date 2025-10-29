<?php
include 'lib/db.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
  echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
  exit;
}

$id = intval($_GET['id']);
$data = $mysqli->query("SELECT * FROM tb_user WHERE id = $id")->fetch_assoc();

if (isset($_POST['update'])) {
  $Nama = $_POST['Nama'];
  $Email = $_POST['Email'];

  // Update data ke database
  $query = $mysqli->prepare("UPDATE tb_user SET Nama = ?, Email = ? WHERE id = ?");
  $query->bind_param("ssi", $Nama, $Email, $id);

  if ($query->execute()) {
    echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Gagal mengupdate data: " . $mysqli->error . "');</script>";
  }

  $query->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data User</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <form method="POST">
    <h2 align="center">Edit Data User</h2>

    <input type="text" name="Nama" value="<?= htmlspecialchars($data['Nama']); ?>" required>
    <textarea name="Email" required><?= htmlspecialchars($data['Email']); ?></textarea>

    <button type="submit" name="update">Update</button>
    <a href="index.php">← Kembali</a>
  </form>
</body>
</html>
