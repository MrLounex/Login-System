<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../index.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("DELETE FROM statistics WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: list.php");
exit();
