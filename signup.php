<?php
require 'db.php';
$secret_code = "escwaterworks";
$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = trim($_POST['code']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if ($code !== $secret_code) {
        $error = "Incorrect secret code.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8 || !preg_match("/[A-Za-z]/", $password) || !preg_match("/\d/", $password)) {
        $error = "Password too weak. Use at least 8 chars, letters and numbers.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $hashed = hash('sha256', $password);
            $stmt = $conn->prepare("INSERT INTO users (Username, Password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed);
            $stmt->execute();
            $success = "Account created successfully. You can now login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4 shadow-lg animated fadeIn" style="width: 400px;">
        <h4 class="text-center mb-3">Create Account</h4>
        <form method="POST">
            <input type="text" name="code" class="form-control mb-3" placeholder="Secret Code" required>
            <input type="text" name="username" class="form-control mb-3" placeholder="New Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>
            <?php if ($error): ?>
                <div class="alert alert-danger p-1 text-center"> <?= $error ?> </div>
            <?php elseif ($success): ?>
                <div class="alert alert-success p-1 text-center"> <?= $success ?> </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-success w-100">Sign Up</button>
        </form>
        <hr>
        <a href="index.php" class="btn btn-link w-100">Back to Login</a>
    </div>
</body>
</html>
