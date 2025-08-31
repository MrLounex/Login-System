<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 0.75rem 2rem rgba(0, 0, 0, 0.1);
    }

    .form-control {
      border-radius: 0.75rem;
    }

    .logo {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .title {
      font-weight: 600;
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
<div class="d-flex align-items-center justify-content-center vh-100">
  <div class="col-md-4">
    <div class="card p-4">
      <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="logo" class="logo">
        <div class="title">Login Akun</div>
      </div>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <form action="auth/login.php" method="POST" onsubmit="return validateLogin()">
        <div class="mb-3">
          <input type="text" name="username" id="login-username" class="form-control" placeholder="Username" required />
        </div>
        <div class="mb-3">
          <input type="password" name="password" id="login-password" class="form-control" placeholder="Password" required />
        </div>
        <button type="submit" class="btn btn-primary w-100 rounded-pill">Login</button>
      </form>
      <div class="text-center mt-3">
        Belum punya akun? <a href="register.php">Daftar</a>
      </div>
    </div>
  </div>
</div>
<script src="assets/js/validate.js"></script>
</body>
</html>
