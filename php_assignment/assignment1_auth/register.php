<?php
// register.php — Secure user registration
session_start();
require 'db_connect.php';

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']             ?? '');
    $email    = trim($_POST['email']            ?? '');
    $password = $_POST['password']              ?? '';
    $confirm  = $_POST['confirm_password']      ?? '';

    // Validation
    if (empty($name))                                       $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))         $errors[] = "Invalid email address.";
    if (strlen($password) < 8)                              $errors[] = "Password must be at least 8 characters.";
    if ($password !== $confirm)                             $errors[] = "Passwords do not match.";

    // Check if email already exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) $errors[] = "Email is already registered.";
    mysqli_stmt_close($stmt);

    if (empty($errors)) {
        // Hash password with bcrypt
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Registration successful! Please log in.";
            header("Location: login.php");
            exit;
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Auth System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; min-height: 100vh;
               display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 16px rgba(0,0,0,.1);
                padding: 2rem; width: 100%; max-width: 420px; }
        h2 { font-size: 22px; color: #1a3a5c; margin-bottom: 1.5rem; text-align: center; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151;
                margin-bottom: 4px; margin-top: 12px; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; transition: border-color .2s; }
        input:focus { outline: none; border-color: #2563eb; }
        button { width: 100%; margin-top: 20px; padding: 11px;
                 background: #2563eb; color: #fff; border: none;
                 border-radius: 6px; font-size: 15px; cursor: pointer; font-weight: 600; }
        button:hover { background: #1d4ed8; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca;
                     border-radius: 6px; padding: 10px 14px; margin-bottom: 1rem; }
        .error-box p { color: #dc2626; font-size: 13px; margin: 2px 0; }
        .footer-link { text-align: center; margin-top: 1rem; font-size: 13px; color: #6b7280; }
        .footer-link a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Create Account</h2>

    <?php if (!empty($errors)): ?>
    <div class="error-box">
        <?php foreach ($errors as $e): ?>
            <p>&bull; <?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($name) ?>" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
    <p class="footer-link">Already have an account? <a href="login.php">Log in</a></p>
</div>
</body>
</html>
