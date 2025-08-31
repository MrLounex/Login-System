<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT * FROM projects WHERE user_id=? ORDER BY id ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Projects</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .card { border-radius: 1rem; }
    .thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 6px; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Daftar Projects</h2>
    <a href="add.php" class="btn btn-success">+ Tambah Project</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table align-middle table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th style="width: 50px;">No</th>
            <th style="width: 100px;">Thumbnail</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th style="width: 120px;">Link</th>
            <th style="width: 150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php $no = 1; // nomor urut manual ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if ($row['thumbnail']): ?>
                  <img src="../../uploads/projects/<?= htmlspecialchars($row['thumbnail']) ?>" class="thumb">
                <?php else: ?>
                  <span class="text-muted">No Image</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
              <td>
                <?php if ($row['link']): ?>
                  <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus project ini?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada project</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4">
    <a href="../../dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>
