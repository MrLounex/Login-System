<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register</title>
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

    .popup {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    }

    .popup-content {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      width: 90%;
      max-width: 300px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .popup-content p {
      margin-bottom: 20px;
      font-size: 16px;
    }

    .popup-content button {
      padding: 10px 20px;
      background-color: #28a745;
      border: none;
      color: #fff;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- ✅ POPUP Sukses -->
<?php if (isset($_SESSION['success'])): ?>
  <div id="popup-success" class="popup">
    <div class="popup-content">
      <p><?= $_SESSION['success']; ?></p>
      <button onclick="goToLogin()">OK</button>
    </div>
  </div>
  <script>
    function goToLogin() {
      window.location.href = "index.php";
    }
  </script>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- ❌ POPUP Error -->
<?php if (isset($_SESSION['error'])): ?>
  <div id="popup-error" class="popup">
    <div class="popup-content">
      <p><?= $_SESSION['error']; ?></p>
      <button onclick="closePopup('popup-error')">OK</button>
    </div>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- ❗ POPUP JS Validasi -->
<div id="js-popup" class="popup" style="display: none;">
  <div class="popup-content">
    <p id="js-popup-message"></p>
    <button onclick="closePopup('js-popup')">OK</button>
  </div>
</div>

<div class="d-flex align-items-center justify-content-center vh-100">
  <div class="col-md-4">
    <div class="card p-4">
      <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="logo" class="logo">
        <div class="title">Buat Akun Baru</div>
      </div>

      <form action="auth/register.php" method="POST" onsubmit="return validateRegister()">
        <div class="mb-3">
          <input type="text" name="username" id="reg-username" class="form-control" placeholder="Username" required />
        </div>
        <div class="mb-3">
          <input type="password" name="password" id="reg-password" class="form-control" placeholder="Password" required />
        </div>
        <button type="submit" class="btn btn-success w-100 rounded-pill">Daftar</button>
      </form>

      <div class="text-center mt-3">
        Sudah punya akun? <a href="index.php">Login di sini</a>
      </div>
    </div>
  </div>
</div>

<script>
  function closePopup(id) {
    document.getElementById(id).style.display = "none";
  }

  function showJsPopup(message) {
    document.getElementById("js-popup-message").innerText = message;
    document.getElementById("js-popup").style.display = "flex";
  }

  function validateRegister() {
    const username = document.getElementById("reg-username").value.trim();
    const password = document.getElementById("reg-password").value.trim();

    if (username.length < 4) {
      showJsPopup("Username minimal 4 karakter.");
      return false;
    }

    if (password.length < 6) {
      showJsPopup("Password minimal 6 karakter.");
      return false;
    }

    return true;
  }
</script>
</body>
</html>
