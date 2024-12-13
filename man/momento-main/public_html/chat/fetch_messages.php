<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['user_id'])) {
    exit('Unauthorized');
}

$sender_id = $_SESSION['user_id'];
$receiver_id = $_GET['user_id'];

// Fetch messages between the sender and receiver
$stmt = $pdo->prepare("SELECT * FROM messages WHERE 
    (sender_id = :sender_id AND receiver_id = :receiver_id) OR 
    (sender_id = :receiver_id AND receiver_id = :sender_id) 
    ORDER BY timestamp ASC");
$stmt->execute([
    'sender_id' => $sender_id,
    'receiver_id' => $receiver_id
]);
$messages = $stmt->fetchAll();

foreach ($messages as $message) {
    echo '<div class="message">';
    echo '<p><strong>' . htmlspecialchars($message['sender_id'] == $sender_id ? 'You' : 'User') . ': </strong>' . htmlspecialchars($message['message']) . '</p>';
    echo '</div>';
}
?>
