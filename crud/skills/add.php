<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $skill_name = trim($_POST['skill_name']);
    $level = trim($_POST['level']);
    $user_id = $_SESSION["user_id"];

    if ($skill_name) {
        $stmt = $conn->prepare("INSERT INTO skills (user_id, skill_name, level) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $skill_name, $level);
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
  <title>Tambah Skill</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Tambah Skill</h2>
  <form method="POST" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Nama Skill</label>
      <input type="text" name="skill_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Tingkat</label>
      <select name="level" class="form-control">
        <option value="Beginner">Beginner</option>
        <option value="Intermediate">Intermediate</option>
        <option value="Advanced">Advanced</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="list.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
