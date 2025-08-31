<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $value = trim($_POST['value']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION["user_id"];

    if ($title && $value) {
        $stmt = $conn->prepare("INSERT INTO statistics (user_id, title, value, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $title, $value, $description);
        $stmt->execute();
    }

    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Statistik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Tambah Statistik</h2>
  <form method="POST" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nilai</label>
      <input type="text" name="value" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="list.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
