<?php
session_start();
require_once "config/db.php";
$id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"]);

  // Upload foto
  if ($_FILES["photo"]["error"] == 0) {
    $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $filename = "user_" . $id . "." . $ext;
    move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $filename);

    $stmt = $conn->prepare("UPDATE users SET email = ?, photo = ? WHERE id = ?");
    $stmt->bind_param("ssi", $email, $filename, $id);
  } else {
    $stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
    $stmt->bind_param("si", $email, $id);
  }

  $stmt->execute();
  $stmt->close();
  header("Location: dashboard.php");
  exit();
}

// Ambil data lama
$stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card p-4 col-md-6 mx-auto">
    <h4>Edit Profil</h4>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Foto Profil</label>
        <input type="file" name="photo" class="form-control">
      </div>
      <button class="btn btn-success">Simpan</button>
      <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
</body>
</html>
