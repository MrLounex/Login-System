<?php
session_start();
require_once "config/db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT username, email, photo FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($username, $email, $photo);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f1f3f5; font-family: 'Segoe UI', sans-serif; }
    .avatar { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; }
    .card { border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; }
    .card:hover { transform: translateY(-5px); }
    .stat-card { background: #fff; padding: 20px; border-radius: 1rem; text-align: center; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm px-4">
  <span class="navbar-brand fw-bold">MyDashboard</span>
  <div class="d-flex align-items-center">
    <img src="uploads/<?= htmlspecialchars($photo) ?>" class="rounded-circle" width="40" height="40">
    <span class="ms-2"><?= htmlspecialchars($username) ?></span>
    <a href="auth/logout.php" class="btn btn-outline-danger btn-sm ms-3">Logout</a>
  </div>
</nav>

<!-- Content -->
<div class="container py-5">
  <!-- Profile Section -->
  <div class="text-center mb-4">
    <img src="uploads/<?= htmlspecialchars($photo) ?>" class="avatar mb-2">
    <h4><?= htmlspecialchars($username) ?></h4>
    <p class="text-muted"><?= htmlspecialchars($email ?: 'Belum ada email') ?></p>
    <a href="edit_profile.php" class="btn btn-primary btn-sm">Edit Profil</a>
  </div>

  <!-- Statistik Ringkas -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h5>Total Login</h5>
        <p class="display-6">12</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h5>Skor Aktivitas</h5>
        <p class="display-6">89%</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h5>Terakhir Login</h5>
        <p class="display-6">21 Jul 2025</p>
      </div>
    </div>
  </div>

  <!-- Kelola Section -->
  <div class="row g-4">
    <!-- Projects -->
    <div class="col-md-4">
      <div class="card p-4 h-100 d-flex flex-column">
        <h5 class="fw-bold mb-3"><i class="bi bi-folder-fill text-success"></i> Kelola Projects</h5>
        <a href="crud/projects/list.php" class="btn btn-success mt-auto w-100">Lihat Projects</a>
      </div>
    </div>

    <!-- Skills -->
    <div class="col-md-4">
      <div class="card p-4 h-100 d-flex flex-column">
        <h5 class="fw-bold mb-3"><i class="bi bi-tools text-info"></i> Kelola Skills</h5>
        <a href="crud/skills/list.php" class="btn btn-info mt-auto w-100">Lihat Skills</a>
      </div>
    </div>

    <!-- Statistik Detail -->
    <div class="col-md-4">
      <div class="card p-4 h-100 d-flex flex-column">
        <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-warning"></i> Kelola Statistik</h5>
        <a href="crud/statistics/list.php" class="btn btn-warning mt-auto w-100">Lihat Statistik</a>
      </div>
    </div>
  </div>

  <!-- Informasi Sistem -->
  <div class="mt-5 p-4 bg-white rounded-4 shadow-sm">
    <h5>Informasi Sistem</h5>
    <ul>
      <li>Versi sistem: 1.0.0</li>
      <li>Pengguna aktif: 122</li>
    </ul>
  </div>
</div>

</body>
</html>
