function validateLogin() {
  const u = document.getElementById("login-username").value;
  const p = document.getElementById("login-password").value;
  if (u.trim() === "" || p.trim() === "") {
    alert("Semua field wajib diisi.");
    return false;
  }
  return true;
}

function validateRegister() {
  const u = document.getElementById("reg-username").value;
  const p = document.getElementById("reg-password").value;
  if (u.length < 4) {
    alert("Username minimal 4 karakter.");
    return false;
  }
  if (p.length < 6) {
    alert("Password minimal 6 karakter.");
    return false;
  }
  return true;
}
