<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM skills WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$skill = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $skill_name = trim($_POST['skill_name']);
    $level = trim($_POST['level']);

    $update = $conn->prepare("UPDATE skills SET skill_name=?, level=? WHERE id=? AND user_id=?");
    $update->bind_param("ssii", $skill_name, $level, $id, $user_id);
    $update->execute();

    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Skill</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Edit Skill</h2>
  <form method="POST" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Nama Skill</label>
      <input type="text" name="skill_name" class="form-control" value="<?= htmlspecialchars($skill['skill_name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Tingkat</label>
      <select name="level" class="form-control">
        <option <?= $skill['level']=="Beginner" ? "selected":"" ?>>Beginner</option>
        <option <?= $skill['level']=="Intermediate" ? "selected":"" ?>>Intermediate</option>
        <option <?= $skill['level']=="Advanced" ? "selected":"" ?>>Advanced</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="list.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
