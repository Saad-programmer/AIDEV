<?php
session_start();
include("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect text form data
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $description = $_POST['description'];
    $instructor = $_POST['instructor'];
    $about = $_POST['about'];
    $skill1 = $_POST['skill1'];
    $skill2 = $_POST['skill2'];
    $skill3 = $_POST['skill3'];
    $duration = $_POST['duration'];
    $language = $_POST['language'];
    $level = $_POST['level'];
    
    $today = date("Y-m-d");

    if ($event_date < $today) {
        $successMessage = "You cannot select a date in the past.";
    } else {
        // Handle file upload
        $imagePath = ""; // Initialize the image path to an empty string

        if ($_FILES["event_image"]["name"]) {
            $imageDir = "uploads/"; // Directory where the images will be stored
            $imagePath = $imageDir . $_FILES["event_image"]["name"];
            move_uploaded_file($_FILES["event_image"]["tmp_name"], $imagePath);
        }

        // Handle instructor image upload
        $instructorImagePath = ""; // Initialize the image path to an empty string

        if ($_FILES["ins_img"]["name"]) {
            $imageDir = "uploads/"; // Directory where the images will be stored
            $instructorImagePath = $imageDir . $_FILES["ins_img"]["name"];
            move_uploaded_file($_FILES["ins_img"]["tmp_name"], $instructorImagePath);
        }

        $imageDir2="man/admin_panel/event/uploads/";
        $imagePath2 = $imageDir2 . $_FILES["event_image"]["name"];
        $imageDir3 ="man/admin_panel/event/uploads/"; // Directory where the images will be stored
        $instructorImagePath2 = $imageDir3 . $_FILES["ins_img"]["name"];
       
        // Insert data into database
        if (!empty($event_name) && !empty($event_date) && !empty($event_time) && !empty($instructor)) {
            $query = "INSERT INTO events (event_name, event_date, event_time, event_image, description, instructor, about, skill1, skill2, skill3, duration, language, level, ins_img) 
                      VALUES ('$event_name', '$event_date', '$event_time', '$imagePath2', '$description', '$instructor', '$about', '$skill1', '$skill2', '$skill3', '$duration', '$language', '$level', '$instructorImagePath2')";

            if (mysqli_query($sqli, $query)) {
                echo "<script>alert('Event registration successful');</script>";
                header("Location: event.php");
                exit();
            } else {
                echo "<script>alert('Error: " . mysqli_error($sqli) . "');</script>";
            }
        } else {
            echo "<script>alert('Please fill in all required fields.');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="http://cb.mitindia.edu/cb/workshopimages/cbi1.png">
    <title>Edit Events</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #333;
        }

        /* Navbar styling */
        .navbar {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            background: #333;
            color: #fff;
        }

        .navbar h1 {
            font-size: 24px;
            margin: 0;
            color: #fff;
        }

        .navbar a {
            margin-left: auto;
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            font-size: 16px;
        }

        .navbar a:hover {
            background-color: #575757;
            border-radius: 4px;
        }

        .form-container {
            display: flex;
            justify-content: center;
            padding: 30px;
        }

        .formbg {
            width: 100%;
            max-width: 800px;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out;
        }

        h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Form styling */
        .field-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .field {
            flex: 1 1 calc(50% - 20px);
            margin-bottom: 20px;
        }

        .field-full {
            flex: 1 1 100%;
        }

        .field label {
            display: block;
            font-size: 14px;
            color: #777;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            border-color: #6a11cb;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.15);
        }

        .field textarea {
            resize: vertical;
            min-height: 80px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px 16px;
            border: none;
            background-color: #6a11cb;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #2575fc;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h1>Edit Events</h1>
        <a href="../dashboard.php">Home</a>
        <a href="event.php">Edit Events</a>
        <a href="contact.php">Contact</a>
    </div>

    <div class="form-container">
        <div class="formbg">
            <h2>Event Registration</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="field-group">
                    <div class="field">
                        <label for="event_name">Event Name:</label>
                        <input type="text" id="event_name" name="event_name" required>
                    </div>
                    <div class="field">
                        <label for="event_date">Event Date:</label>
                        <input type="date" id="event_date" name="event_date" required>
                    </div>
                </div>
                <div class="field-group">
                    <div class="field">
                        <label for="event_time">Event Time:</label>
                        <input type="time" id="event_time" name="event_time" required>
                    </div>
                    <div class="field">
                    <label for="event_image">Event Image:</label>
                    <input type="file" id="event_image" name="event_image" accept="image/*">
                </div>
                </div>
                <div class="field field-full">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <div class="field">
                    <label for="instructor">Instructor Name:</label>
                    <input type="text" id="instructor" name="instructor" required>
                </div>
                <div class="field">
                        <label for="ins_img">Instructor Image:</label>
                        <input type="file" id="ins_img" name="ins_img" accept="image/*">
                    </div>
                <div class="field field-full">
                    <label for="about">About:</label>
                    <textarea id="about" name="about"></textarea>
                </div>
                <div class="field-group">
                    <div class="field">
                        <label for="skill1">Skill 1:</label>
                        <input type="text" id="skill1" name="skill1">
                    </div>
                    <div class="field">
                        <label for="skill2">Skill 2:</label>
                        <input type="text" id="skill2" name="skill2">
                    </div>
                    <div class="field">
                        <label for="skill3">Skill 3:</label>
                        <input type="text" id="skill3" name="skill3">
                    </div>
                </div>
                <div class="field">
                    <label for="duration">Duration:</label>
                    <input type="text" id="duration" name="duration">
                </div>
                <div class="field">
                    <label for="language">Language:</label>
                    <input type="text" id="language" name="language">
                </div>
                <div class="field">
                    <label for="level">Level:</label>
                    <input type="text" id="level" name="level">
                </div>
                <input type="submit" value="Register Event">
            </form>
        </div>
    </div>
</body>

</html>
