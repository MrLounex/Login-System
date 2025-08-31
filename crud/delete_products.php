<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
header("Location: products.php");
exit();
