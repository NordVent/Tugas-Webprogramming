<?php
include 'lib/db.php';

// Pastikan parameter id dikirim
if (isset($_GET['id'])) {
  $id = intval($_GET['id']); // ubah ke integer untuk keamanan

  // Jalankan query hapus
  $query = $mysqli->prepare("DELETE FROM tb_user WHERE id = ?");
  $query->bind_param("i", $id);

  if ($query->execute()) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Gagal menghapus data: " . $mysqli->error . "'); window.location='index.php';</script>";
  }

  $query->close();
} else {
  echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
}
?>
