<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM statistics WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stat = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $value = trim($_POST['value']);
    $description = trim($_POST['description']);

    $update = $conn->prepare("UPDATE statistics SET title=?, value=?, description=? WHERE id=? AND user_id=?");
    $update->bind_param("sssii", $title, $value, $description, $id, $user_id);
    $update->execute();

    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Statistik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Edit Statistik</h2>
  <form method="POST" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($stat['title']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nilai</label>
      <input type="text" name="value" class="form-control" value="<?= htmlspecialchars($stat['value']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($stat['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="list.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
