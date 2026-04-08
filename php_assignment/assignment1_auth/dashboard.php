<?php
// dashboard.php — Protected dashboard (only accessible after login)
session_start();

// Guard: redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userName = htmlspecialchars($_SESSION['user_name']);
$userId   = (int) $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Auth System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; min-height: 100vh; padding: 2rem 1rem; }
        .wrapper { max-width: 700px; margin: 0 auto; }
        .topbar { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08);
                  padding: 1rem 1.5rem; display: flex; justify-content: space-between;
                  align-items: center; margin-bottom: 1.5rem; }
        .topbar h1 { font-size: 20px; color: #1a3a5c; }
        .topbar .user { font-size: 13px; color: #6b7280; }
        .logout-btn { padding: 8px 16px; background: #f3f4f6; border: 1px solid #e5e7eb;
                      border-radius: 6px; font-size: 13px; color: #374151;
                      text-decoration: none; font-weight: 600; }
        .logout-btn:hover { background: #e5e7eb; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08);
                padding: 1.25rem 1.5rem; }
        .card h3 { font-size: 13px; font-weight: 600; color: #6b7280;
                   text-transform: uppercase; letter-spacing: .05em; margin-bottom: .75rem; }
        .card .value { font-size: 15px; color: #111827; margin-bottom: 4px; }
        .card .value span { color: #2563eb; font-weight: 600; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 99px;
                 font-size: 12px; font-weight: 600; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-blue  { background: #dbeafe; color: #1d4ed8; }
        @media(max-width:500px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p class="user">Welcome back, <strong><?= $userName ?></strong></p>
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Account Info</h3>
            <p class="value">User ID: <span><?= $userId ?></span></p>
            <p class="value">Name: <span><?= $userName ?></span></p>
            <p style="margin-top:8px;">
                <span class="badge badge-green">&#10003; Authenticated</span>
            </p>
        </div>
        <div class="card">
            <h3>Session Details</h3>
            <p class="value" style="word-break:break-all;font-size:12px;">
                ID: <?= session_id() ?>
            </p>
            <p style="margin-top:8px;">
                <span class="badge badge-blue">Session Active</span>
            </p>
        </div>
        <div class="card">
            <h3>Remember Me Cookie</h3>
            <?php if (isset($_COOKIE['remember_token'])): ?>
                <p class="value">Status: <span>Active</span></p>
                <p style="color:#6b7280;font-size:12px;margin-top:4px;">Expires in 30 days</p>
            <?php else: ?>
                <p class="value" style="color:#6b7280;">Not set</p>
                <p style="color:#9ca3af;font-size:12px;margin-top:4px;">Login with "Remember Me" to activate</p>
            <?php endif; ?>
        </div>
        <div class="card">
            <h3>Security</h3>
            <p class="value" style="font-size:13px;">Password: <span>bcrypt hashed</span></p>
            <p class="value" style="font-size:13px;">Session: <span>Regenerated on login</span></p>
            <p class="value" style="font-size:13px;">Cookie: <span>HttpOnly + SameSite</span></p>
        </div>
    </div>
</div>
</body>
</html>
