<?php
include 'lib/db.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data User</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <h2>Data User</h2>

  <div class="container">
    <a href="tambah.php" class="btn tambah">+ Tambah Data</a>
  </div>

  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = $mysqli->query("SELECT * FROM tb_user ORDER BY id DESC");
    while ($row = $query->fetch_assoc()) {
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['Nama']); ?></td>
        <td><?= htmlspecialchars($row['Email']); ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
          <a href="hapus.php?id=<?= $row['id']; ?>" class="btn hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
      </tr>
    <?php } ?>
  </table>

</body>
</html>
