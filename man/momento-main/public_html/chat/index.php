<?php
session_start();
include 'config.php';
require_once('../../core/db_functions.php');
require_once('../../core/utility_functions.php');

$conn = connect_to_db();
$user_id = $_SESSION['user_id'];
$user_post_count = get_user_post_count($conn, $user_id);
$user_followers = get_user_followers($conn, $user_id);
$user_followers_count = count($user_followers);
$user_following = get_followed_users_by_user($conn, $user_id);
$user_following_count = count($user_following);

$active_page = get_active_page();

$poster_profile_picture = $_SESSION['user_profile_picture_path'];
$profile_pic_compression_settings = "w_500/f_auto,q_auto:eco";
$profile_pic_transformed_url = add_transformation_parameters($poster_profile_picture, $profile_pic_compression_settings);

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch users for search
$stmt = $pdo->prepare("SELECT id, username, full_name, profile_picture_path FROM users_table WHERE id != :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messenger</title>
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Additional CSS styles */
        .header {
            position: relative; /* Allows positioning of child elements */
        }

        .user-info {
            position: absolute; /* Position user info at top right */
            right: 20px; /* Adjust distance from right */
            top: 50%; /* Center vertically */
            transform: translateY(-50%); /* Adjust for true vertical centering */
            display: flex;
            align-items: center;
        }

        .user-name {
            margin-right: 10px;
            color: white; /* Ensures text is readable on blue background */
            font-weight: bold; /* Optional: make the username bold */
        }

        .avatar {
            width: 40px; /* Slightly larger for better visibility */
            height: 40px;
            border-radius: 50%; /* Make it circular */
            border: 2px solid white; /* Optional: adds a border for emphasis */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3); /* Optional: subtle shadow */
        }
    </style>
</head>
<body>
<div class="wrapper">
    <header class="header">
        <div class="header-container">
            <div class="header-left"><a href="../index.php">  <img src="../images/logo-icon.svg" width="28" height="28" alt="Logo"></a></div>
            <div class="header-middle">
                <h3>Messenger</h3>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <span class="user-name">
                        <?php    
                            echo isset($_SESSION['user_username']) ? htmlspecialchars($_SESSION['user_username']) : 'Guest';
                        ?>
                    </span>
                    <img class="home-navbar-user-profile-picture avatar" src="<?php echo $profile_pic_transformed_url; ?>"
                    alt="User profile picture">
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="sidebar">
            <div class="user-list">
                <?php if ($users): ?>
                    <?php foreach ($users as $user): ?>
                        <div class="user-item" data-user-id="<?= htmlspecialchars($user['id']); ?>">
                            <img class="user-avatar" src="<?= htmlspecialchars($user['profile_picture_path']); ?>" alt="<?= htmlspecialchars($user['full_name']); ?>">
                            <div class="user-details">
                                <h3 class="user-fullname"><?= htmlspecialchars($user['full_name']); ?></h3>
                                <p class="user-username">@<?= htmlspecialchars($user['username']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-users">No other users available for messaging.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="chat-container">
            <h2>Chat Window</h2>
            <div id="chat-box" class="chat-box">
                <!-- Messages will display here dynamically -->
            </div>
            <!-- Inside your <form> tag -->
<form id="message-form" action="send_message.php" method="POST" style="display:none;">
    <input type="hidden" name="receiver_id" id="receiver_id">
    <div class="input-container">
        <textarea class="message-input" name="message" required placeholder="Type a message..."></textarea>
        <button class="emoji-button" type="button">&#128512;</button>
        <button class="send-button" type="submit">
            <img src="path/to/send-icon.svg" alt="Send" width="24" height="24">
        </button>
    </div>
</form>

<!-- Include EmojiButton Library -->
<script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@3.3.4/dist/emoji-button.min.js"></script>

<!-- Add this JavaScript at the end of your <body> tag -->
<script>
    const button = document.querySelector('.emoji-button');
    const textarea = document.querySelector('.message-input');
    const picker = new EmojiButton();

    button.addEventListener('click', () => {
        picker.togglePicker(button);
    });

    picker.on('emoji', emoji => {
        textarea.value += emoji;
        textarea.focus(); // Keep the textarea focused
    });
</script>

<style>
/* Additional CSS Styles for Modern Look */
.input-container {
    display: flex;
    align-items: center;
    border: 1px solid #ccc; /* Border for the input area */
    border-radius: 5px;
    padding: 5px;
}

.message-input {
    flex: 1; /* Takes the remaining space */
    border: none; /* No border for a cleaner look */
    outline: none; /* Removes default outline */
    padding: 10px; /* Padding for better text entry */
    border-radius: 5px; /* Rounded corners */
}

.emoji-button {
    background: transparent; /* No background for a modern look */
    border: none; /* No border */
    font-size: 20px; /* Larger font for emojis */
    cursor: pointer; /* Pointer cursor for better UX */
    margin-left: 5px; /* Space between textarea and button */
}

.send-button {
    background-color: #0084ff; /* Color for the send button */
    border: none; /* No border */
    border-radius: 5px; /* Rounded corners */
    padding: 8px; /* Padding for button */
    margin-left: 5px; /* Space between emoji and send button */
    cursor: pointer; /* Pointer cursor */
}

.send-button img {
    width: 24px; /* Icon size */
    height: 24px; /* Icon size */
}
</style>

        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to each user item
    document.querySelectorAll('.user-item').forEach(function(userItem) {
        userItem.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            loadChat(userId);
        });
    });
    
    // Function to load chat messages via AJAX
    function loadChat(userId) {
        fetch(`fetch_messages.php?user_id=${userId}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById('chat-box').innerHTML = data;
                document.getElementById('receiver_id').value = userId;
                document.getElementById('message-form').style.display = 'block';
            })
            .catch(error => console.error('Error loading chat:', error));
    }
});
</script>

<style>
/* Existing CSS Styles */
body, html {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

.wrapper {
    display: flex;
    flex-direction: column;
    height: 100vh;
}

/* Header styles */
.header {
    background-color: #0084ff;
    color: white;
    padding: 15px;
}

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-middle h3 {
    margin: 0;
    font-weight: 600;
}

/* Main content layout */
.main-content {
    display: flex;
    flex: 1;
}

/* Sidebar for user list */
.sidebar {
    width: 250px;
    background-color: #f0f2f5;
    border-right: 1px solid #ddd;
    overflow-y: auto;
}

.user-list {
    padding: 15px;
}

.user-item {
    display: flex;
    align-items: flex-start;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    margin-right: 10px;
}

.user-details h3 {
    margin: 0;
    font-size: 1rem;
}

.user-details p {
    margin: 3px 0 0;
    color: #555;
}

/* Chat container */
.chat-container {
    flex: 1;
    padding: 15px;
    display: flex;
    flex-direction: column;
}

.chat-box {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
    background-color: white;
    overflow-y: auto;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
