<?php
// view_contacts.php — Read and display all contacts from XML
require 'xml_handler.php';

// Handle delete request
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    deleteContactFromXML($_GET['delete']);
    header("Location: view_contacts.php");
    exit;
}

$contacts = getAllContacts();
$total    = count($contacts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stored Contacts</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5;
               min-height: 100vh; padding: 2rem 1rem; }
        .wrapper { max-width: 800px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center;
                  margin-bottom: 1.5rem; }
        h2 { font-size: 22px; color: #1a3a5c; }
        .count { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .back-btn { padding: 8px 16px; background: #fff; border: 1px solid #e5e7eb;
                    border-radius: 6px; font-size: 13px; color: #374151;
                    text-decoration: none; font-weight: 600; }
        .back-btn:hover { background: #f3f4f6; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08);
                padding: 1.25rem 1.5rem; margin-bottom: 1rem; }
        .card-top { display: flex; justify-content: space-between; align-items: flex-start;
                    margin-bottom: 8px; }
        .sender-name { font-weight: 700; font-size: 15px; color: #111827; }
        .sender-email { font-size: 13px; color: #6b7280; font-weight: normal; }
        .timestamp { font-size: 12px; color: #9ca3af; }
        .subject-badge { display: inline-block; background: #eff6ff; color: #1d4ed8;
                         font-size: 12px; font-weight: 600; padding: 3px 10px;
                         border-radius: 4px; margin-bottom: 8px; }
        .message-text { font-size: 13px; color: #6b7280; line-height: 1.6; }
        .delete-btn { font-size: 12px; color: #ef4444; text-decoration: none;
                      padding: 5px 10px; border: 1px solid #fca5a5; border-radius: 5px;
                      white-space: nowrap; }
        .delete-btn:hover { background: #fef2f2; }
        .empty-state { text-align: center; padding: 3rem; color: #9ca3af;
                       background: #fff; border-radius: 10px; }
        .empty-state a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div>
            <h2>Stored Contacts</h2>
            <p class="count"><?= $total ?> message<?= $total !== 1 ? 's' : '' ?> in contacts.xml</p>
        </div>
        <a href="contact.php" class="back-btn">&larr; New Message</a>
    </div>

    <?php if (empty($contacts)): ?>
    <div class="empty-state">
        <p style="font-size:15px;">No contacts yet.</p>
        <p style="margin-top:.5rem;"><a href="contact.php">Send the first message</a></p>
    </div>
    <?php else: ?>
        <?php foreach ($contacts as $c): ?>
        <div class="card">
            <div class="card-top">
                <div>
                    <div class="sender-name">
                        <?= htmlspecialchars($c['name']) ?>
                        <span class="sender-email">&lt;<?= htmlspecialchars($c['email']) ?>&gt;</span>
                    </div>
                    <div class="timestamp"><?= htmlspecialchars($c['timestamp']) ?></div>
                </div>
                <a class="delete-btn"
                   href="view_contacts.php?delete=<?= urlencode($c['id']) ?>"
                   onclick="return confirm('Delete this contact?')">
                   &times; Delete
                </a>
            </div>
            <div class="subject-badge"><?= htmlspecialchars($c['subject']) ?></div>
            <p class="message-text"><?= nl2br(htmlspecialchars($c['message'])) ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
