<?php
session_start();
require_once "../../config/db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) {
    die("Project tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];

    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, link=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $title, $description, $link, $id, $_SESSION["user_id"]);
    $stmt->execute();

    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2>Edit Project</h2>
  <form method="POST" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label>Judul</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($project['title']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($project['description']) ?></textarea>
    </div>
    <div class="mb-3">
      <label>Link</label>
      <input type="url" name="link" class="form-control" value="<?= htmlspecialchars($project['link']) ?>">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="list.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
