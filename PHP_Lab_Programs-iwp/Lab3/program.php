<?php
echo "========================================\n";
echo "   Lab 3: Form Handling and Validation\n";
echo "========================================\n\n";

// Simulated form inputs (replacing actual HTML POST)
$formData = [
    ["name" => "Ravi Kumar",   "email" => "ravi@gmail.com",   "mobile" => "9876543210"],
    ["name" => "",             "email" => "bad-email",         "mobile" => "12345"],
    ["name" => "Priya Sharma", "email" => "priya@yahoo.com",  "mobile" => "8765432109"],
    ["name" => "Test<script>", "email" => "test@example.com", "mobile" => "9988776655"],
];

function validateForm($data) {
    $errors = [];
    $name   = trim($data['name']);
    $email  = trim($data['email']);
    $mobile = trim($data['mobile']);

    if (empty($name))  $errors[] = "Name is required.";
    if (empty($email)) $errors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (empty($mobile)) $errors[] = "Mobile is required.";
    elseif (!preg_match('/^[6-9]\d{9}$/', $mobile)) $errors[] = "Invalid mobile (10 digits, starts 6-9).";

    return $errors;
}

foreach ($formData as $i => $data) {
    echo "--- Test Case " . ($i + 1) . " ---\n";
    echo "Input  => Name: \"{$data['name']}\", Email: \"{$data['email']}\", Mobile: \"{$data['mobile']}\"\n";

    $errors = validateForm($data);
    if (empty($errors)) {
        $safeName   = htmlspecialchars(strip_tags($data['name']));
        $safeEmail  = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
        $safeMobile = preg_replace('/\D/', '', $data['mobile']);
        echo "Status => VALID\n";
        echo "Output => Name: \"$safeName\", Email: \"$safeEmail\", Mobile: \"$safeMobile\"\n";
    } else {
        echo "Status => INVALID\n";
        foreach ($errors as $e) echo "  Error: $e\n";
    }
    echo "\n";
}
echo "========================================\n";
