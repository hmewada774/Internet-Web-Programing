<?php
// login.php — Login with session and "Remember Me" cookie
session_start();
require 'db_connect.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Auto-login from Remember Me cookie
if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $stmt  = mysqli_prepare($conn, "SELECT id, name FROM users WHERE remember_token = ?");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($user = mysqli_fetch_assoc($res)) {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
        exit;
    }
    mysqli_stmt_close($stmt);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $remember = isset($_POST['remember']);

    $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Set "Remember Me" cookie for 30 days
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, [
                'expires'  => time() + (30 * 24 * 3600),
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            // Store token in database
            $upd = mysqli_prepare($conn, "UPDATE users SET remember_token = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "si", $token, $user['id']);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
        }

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Auth System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; min-height: 100vh;
               display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 16px rgba(0,0,0,.1);
                padding: 2rem; width: 100%; max-width: 400px; }
        h2 { font-size: 22px; color: #1a3a5c; margin-bottom: 1.5rem; text-align: center; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151;
                margin-bottom: 4px; margin-top: 12px; }
        input[type=email], input[type=password] {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; transition: border-color .2s; }
        input:focus { outline: none; border-color: #2563eb; }
        .remember-row { display: flex; align-items: center; gap: 8px; margin-top: 14px; }
        .remember-row input { width: auto; }
        .remember-row label { margin: 0; font-weight: normal; font-size: 13px; }
        button { width: 100%; margin-top: 20px; padding: 11px;
                 background: #2563eb; color: #fff; border: none;
                 border-radius: 6px; font-size: 15px; cursor: pointer; font-weight: 600; }
        button:hover { background: #1d4ed8; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca;
                     border-radius: 6px; padding: 10px 14px; margin-bottom: 1rem; }
        .error-box p { color: #dc2626; font-size: 13px; }
        .success-box { background: #f0fdf4; border: 1px solid #bbf7d0;
                       border-radius: 6px; padding: 10px 14px; margin-bottom: 1rem; }
        .success-box p { color: #16a34a; font-size: 13px; }
        .footer-link { text-align: center; margin-top: 1rem; font-size: 13px; color: #6b7280; }
        .footer-link a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Sign In</h2>

    <?php if ($error): ?>
    <div class="error-box"><p><?= htmlspecialchars($error) ?></p></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="success-box"><p><?= htmlspecialchars($_SESSION['success']) ?></p></div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <div class="remember-row">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me for 30 days</label>
        </div>

        <button type="submit">Log In</button>
    </form>
    <p class="footer-link">No account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
