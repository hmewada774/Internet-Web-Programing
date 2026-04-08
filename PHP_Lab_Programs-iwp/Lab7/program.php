<?php
echo "========================================\n";
echo "   Lab 7: Session-Based Login System\n";
echo "========================================\n\n";

// In a real web app this uses session_start(), $_POST, header().
// Here we simulate the full logic for CLI demonstration.

// Simulated user database
$users = [
    ["id" => 1, "username" => "admin",  "password" => password_hash("admin123", PASSWORD_BCRYPT), "role" => "Admin"],
    ["id" => 2, "username" => "ravi",   "password" => password_hash("ravi@pass", PASSWORD_BCRYPT), "role" => "Student"],
    ["id" => 3, "username" => "priya",  "password" => password_hash("priya456", PASSWORD_BCRYPT),  "role" => "Teacher"],
];

function findUser($users, $username) {
    foreach ($users as $u) if ($u['username'] === $username) return $u;
    return null;
}

function login($users, &$session, $username, $password) {
    $user = findUser($users, $username);
    if ($user && password_verify($password, $user['password'])) {
        $session['logged_in']  = true;
        $session['user_id']    = $user['id'];
        $session['username']   = $user['username'];
        $session['role']       = $user['role'];
        $session['login_time'] = date("H:i:s");
        return "LOGIN SUCCESS";
    }
    return "LOGIN FAILED: Invalid credentials";
}

function dashboard($session) {
    if (!isset($session['logged_in']) || !$session['logged_in']) {
        return "ACCESS DENIED: Please log in first.";
    }
    return "Welcome, {$session['username']}! Role: {$session['role']} | Login at: {$session['login_time']}";
}

function logout(&$session) {
    $session = [];
    return "LOGGED OUT: Session destroyed.";
}

// --- Test Cases ---
$session = [];
$tests = [
    ["admin", "admin123"],
    ["ravi",  "wrongpass"],
    ["priya", "priya456"],
    ["ghost", "nopass"],
];

foreach ($tests as [$user, $pass]) {
    echo "--- Attempt: user='$user' pass='$pass' ---\n";
    echo login($users, $session, $user, $pass) . "\n";
    echo dashboard($session) . "\n";
    if (!empty($session)) echo logout($session) . "\n";
    echo "\n";
}
echo "========================================\n";
