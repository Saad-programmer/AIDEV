<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not authenticated
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch messages for the logged-in user
$stmt = $pdo->prepare("
    SELECT 
        messages.message,
        messages.timestamp,
        sender.username AS sender_username,
        receiver.username AS receiver_username
    FROM 
        messages
    JOIN 
        users_table AS sender ON messages.sender_id = sender.id
    JOIN 
        users_table AS receiver ON messages.receiver_id = receiver.id
    WHERE 
        receiver.id = :user_id OR sender.id = :user_id
    ORDER BY 
        messages.timestamp DESC
");
$stmt->execute(['user_id' => $user_id]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f0f2f5; 
            margin: 0; 
            padding: 20px; 
        }
        h1 { 
            text-align: center; 
            color: #333; 
        }
        .message-container {
            max-width: 600px; 
            margin: 20px auto; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); 
            padding: 20px;
        }
        .message { 
            border-bottom: 1px solid #e0e0e0; 
            padding: 10px 0; 
            display: flex; 
            flex-direction: column; 
        }
        .sender { 
            font-weight: bold; 
            color: #007bff; 
        }
        .timestamp { 
            font-size: 0.8em; 
            color: #999; 
        }
        .no-messages {
            text-align: center; 
            color: #666; 
            margin-top: 20px;
        }
        a {
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            padding: 10px; 
            background-color: #007bff; 
            color: white; 
            border-radius: 5px; 
            text-decoration: none;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Your Messages</h1>
    <div class="message-container">
        <?php if ($messages): ?>
            <?php foreach ($messages as $msg): ?>
                <div class="message">
                    <span class="sender"><?= htmlspecialchars($msg['sender_username']); ?>:</span>
                    <span><?= htmlspecialchars($msg['message']); ?></span>
                    <span class="timestamp">(<?= date('Y-m-d H:i:s', strtotime($msg['timestamp'])); ?>)</span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-messages">No messages found.</p>
        <?php endif; ?>
        <a href="index.php">Send a new message</a>
    </div>
</body>
</html>
