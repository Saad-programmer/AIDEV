<?php
session_start();
include("connect.php"); // Database connection

$id = $_SESSION['uid'];
$sql  = "SELECT * FROM students WHERE id='$id'";
$result2=mysqli_query($conn,$sql);
$row=$result2->fetch_assoc();
// Check if the event ID and action are set
if (isset($_GET['id']) && isset($_GET['action'])) {
    $event_id = intval($_GET['id']); // Ensure the ID is an integer
    $action = $_GET['action']; // "join" or "disjoin"

    if ($action == "join") {
        // Insert user into event_participants if they aren't already a participant
        $query = "INSERT IGNORE INTO event_participants (event_id, user_id) VALUES (?, ?)";
        $stmt = $sqli->prepare($query);
        $stmt->bind_param("ii", $event_id, $user_id);
        if ($stmt->execute()) {
            echo "<script>alert('You have successfully joined the event.');</script>";
        } else {
            echo "<script>alert('Error joining event: " . $sqli->error . "');</script>";
        }
        $stmt->close();
    } elseif ($action == "disjoin") {
        // Remove user from event_participants
        $query = "DELETE FROM event_participants WHERE event_id = ? AND user_id = ?";
        $stmt = $sqli->prepare($query);
        $stmt->bind_param("ii", $event_id, $user_id);
        if ($stmt->execute()) {
            echo "<script>alert('You have successfully left the event.');</script>";
        } else {
            echo "<script>alert('Error leaving event: " . $sqli->error . "');</script>";
        }
        $stmt->close();
    }
}

// Redirect back to events page
header("Location: index.php");
exit();
?>
