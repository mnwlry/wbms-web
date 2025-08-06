<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = hash('sha256', trim($_POST['password']));

    $stmt = $conn->prepare("SELECT * FROM users WHERE Username = ? AND Password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid username or password.";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>WBMS | Login</title>
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="assets/js/main.js" defer></script>
  <style>
    body {
      background: url('assets/img/bg.png') no-repeat right center;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .login-box .form-control {
      border-radius: 0.375rem;
    }

    .login-logo {
      display: block;
      margin: 0 auto 20px;
      width: 100px;
    }

    .btn-login {
      background-color: #0d6efd;
      color: #fff;
    }

    .btn-login:hover {
      background-color: #0a58ca;
    }
  </style>
</head>
<body>
<div class="login-box">
  <img src="assets/img/logo.png" alt="Logo" class="login-logo">
  <h4 class="text-center mt-2 fw-bold">Water Billing Management System</h4>

  <form action="login.php" method="POST">
    <div class="mb-3">
      <label for="username" class="form-label"><i class="bi bi-person-circle me-2"></i>Username</label>
      <input type="text" class="form-control" name="username" required autofocus>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
      <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" required>
        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn btn-login w-100">Login</button>
    <div class="mt-3 text-center">
      <a href="#" class="text-decoration-none text-primary" data-bs-toggle="modal" data-bs-target="#secretCodeModal">Create Account</a>
    </div>
  </form>
</div>

<!-- Secret Code Modal -->
<div class="modal fade" id="secretCodeModal" tabindex="-1" aria-labelledby="secretCodeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="secretCodeModalLabel">Enter Secret Code</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="password" class="form-control" id="secretCodeInput" placeholder="Secret Code">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="validateSecretCode()">Continue</button>
      </div>
    </div>
  </div>
</div>

<?php if (isset($_SESSION['error'])): ?>
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="errorModalLabel">Login Failed</h5>
      </div>
      <div class="modal-body">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById("togglePassword").addEventListener("click", function () {
    const passwordInput = document.getElementById("password");
    const icon = this.querySelector("i");

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      icon.classList.remove("bi-eye");
      icon.classList.add("bi-eye-slash");
    } else {
      passwordInput.type = "password";
      icon.classList.remove("bi-eye-slash");
      icon.classList.add("bi-eye");
    }
  });

  window.addEventListener('DOMContentLoaded', () => {
    const errorModal = document.getElementById('errorModal');
    if (errorModal) {
      new bootstrap.Modal(errorModal).show();
    }
  });

  function validateSecretCode() {
    const code = document.getElementById("secretCodeInput").value;
    const correctCode = "escwaterworks"; // match your secret code
    if (code === correctCode) {
      window.location.href = "signup.php";
    } else {
      alert("Incorrect secret code.");
    }
  }
</script>
</body>
</html>
