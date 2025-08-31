<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];

  $photo = $product['photo'];
  if ($_FILES["photo"]["error"] == 0) {
    $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $photo = uniqid().".".$ext;
    move_uploaded_file($_FILES["photo"]["tmp_name"], "../uploads/products/".$photo);
  }

  $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, photo=? WHERE id=?");
  $stmt->bind_param("ssdsi", $name, $desc, $price, $photo, $id);
  $stmt->execute();
  header("Location: products.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2>Edit Produk</h2>
  <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control"><?= $product['description'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Foto</label><br>
      <img src="../uploads/products/<?= $product['photo'] ?>" width="80" class="mb-2"><br>
      <input type="file" name="photo" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="products.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
