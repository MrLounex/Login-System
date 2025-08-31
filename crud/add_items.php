<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];

  $photo = "default.png";
  if ($_FILES["photo"]["error"] == 0) {
    $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $photo = uniqid().".".$ext;
    move_uploaded_file($_FILES["photo"]["tmp_name"], "../uploads/products/".$photo);
  }

  $stmt = $conn->prepare("INSERT INTO products (name, description, price, photo) VALUES (?,?,?,?)");
  $stmt->bind_param("ssds", $name, $desc, $price, $photo);
  $stmt->execute();
  header("Location: products.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2>Tambah Produk</h2>
  <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Foto</label>
      <input type="file" name="photo" class="form-control">
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="products.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
