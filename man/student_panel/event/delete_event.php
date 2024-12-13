<?php
session_start();
include("connect.php");

if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']); // Ensure the ID is an integer

    // Query to delete the event
    $delete_query = "DELETE FROM events WHERE id = $event_id";

    if (mysqli_query($sqli, $delete_query)) {
        echo "<script>alert('Event deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting event: " . mysqli_error($sqli) . "');</script>";
    }
}

// Redirect back to events page
header("Location: events.php");
exit();
?>
