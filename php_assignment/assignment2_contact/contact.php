<?php
// contact.php — Contact form: sends email + stores in XML
require 'xml_handler.php';

$success = '';
$error   = '';
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate inputs
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // ── Step 1: Send email ──────────────────────────────────────────────
        $adminEmail = "admin@yourdomain.com"; // Change this to your admin email
        $headers    = "From: {$name} <{$email}>\r\n"
                    . "Reply-To: {$email}\r\n"
                    . "MIME-Version: 1.0\r\n"
                    . "Content-Type: text/plain; charset=UTF-8\r\n";

        $body = "New contact form submission\n"
              . "===========================\n"
              . "Name:    {$name}\n"
              . "Email:   {$email}\n"
              . "Subject: {$subject}\n\n"
              . "Message:\n{$message}\n";

        $mailSent = mail($adminEmail, "[Contact] " . $subject, $body, $headers);

        // ── Step 2: Save to XML ─────────────────────────────────────────────
        $saved = saveContactToXML($name, $email, $subject, $message);

        if ($mailSent && $saved) {
            $success = "Your message has been sent and saved successfully!";
        } elseif ($saved) {
            $success = "Message saved. (Email may not send on localhost — use SMTP for production.)";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        // Clear fields on success
        if ($success) { $name = $email = $subject = $message = ''; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; min-height: 100vh;
               display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 16px rgba(0,0,0,.1);
                padding: 2rem; width: 100%; max-width: 540px; }
        h2 { font-size: 22px; color: #1a3a5c; margin-bottom: 1.5rem; }
        label { display: block; font-size: 13px; font-weight: 600;
                color: #374151; margin-bottom: 4px; margin-top: 14px; }
        input[type=text], input[type=email], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; font-family: inherit;
            transition: border-color .2s; }
        input:focus, textarea:focus { outline: none; border-color: #2563eb; }
        textarea { height: 130px; resize: vertical; }
        button { margin-top: 20px; padding: 11px 28px; background: #2563eb;
                 color: #fff; border: none; border-radius: 6px;
                 font-size: 15px; cursor: pointer; font-weight: 600; }
        button:hover { background: #1d4ed8; }
        .success-box { background: #f0fdf4; border: 1px solid #86efac;
                       border-radius: 6px; padding: 12px 14px; margin-bottom: 1rem; }
        .success-box p { color: #15803d; font-size: 14px; }
        .error-box { background: #fef2f2; border: 1px solid #fca5a5;
                     border-radius: 6px; padding: 12px 14px; margin-bottom: 1rem; }
        .error-box p { color: #dc2626; font-size: 14px; }
        .view-link { display: block; margin-top: 1rem; text-align: center;
                     font-size: 13px; color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Contact Us</h2>

    <?php if ($success): ?>
    <div class="success-box"><p>&#10003; <?= htmlspecialchars($success) ?></p></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="error-box"><p>&#10007; <?= htmlspecialchars($error) ?></p></div>
    <?php endif; ?>

    <form method="POST" action="contact.php">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($name) ?>" required>

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>" required>

        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject"
               value="<?= htmlspecialchars($subject) ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" required><?= htmlspecialchars($message) ?></textarea>

        <button type="submit">Send Message</button>
    </form>

    <a class="view-link" href="view_contacts.php">View all stored contacts &rarr;</a>
</div>
</body>
</html>
