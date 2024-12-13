<?php
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection settings
$host = 'localhost';
$dbname = 'website';
$username = 'root';
$password = '';

// Create a connection to the database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

$mail = new PHPMailer(true);

// Check if the form was submitted and retrieve the email
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email']; // Make sure this matches your form field

    // Validate the email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
        exit;
    }

    // Insert the email into the database
    try {
        $stmt = $pdo->prepare("INSERT INTO newsletter_db (email) VALUES (:email)");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Error saving email: " . $e->getMessage();
        exit();
    }

    // Now send the email
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'saadaityahiasaw789@gmail.com'; // Your Gmail address
        $mail->Password = 'eudm xefu eqgm lirx'; // Use the 16-character App Password here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('aidevcommunity735@gmail.com', 'AI Dev Community');
        $mail->addAddress($email); // Use the user's email from the form

        // Add the image as an attachment
        $imagePath = 'image\LOGO.png'; // Path to your local image
        $mail->addAttachment($imagePath, 'LOGO.png'); // Correct the extension here if needed

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to our Newsletter!";
        $mail->Body = "<h4>Thanks for subscribing!</h4><p>We're excited to have you in our community of learners!</p>
        <p>Stay connected with us on social media:</p>
        <ul>
            <li><a href='https://www.instagram.com/aidev_communityfsbm' target='_blank'>Instagram</a></li>
            <li><a href='https://www.facebook.com/profile.php?id=61552792641869&mibextid=qi2Omg&rdid=gLS6MVUjcetn1w3k&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2FG6KF7b56dSLF2SYh%2F%3Fmibextid%3Dqi2Omg' target='_blank'>Facebook</a></li>
            <li><a href='https://api.whatsapp.com/send?phone=362' target='_blank'>WhatsApp</a></li>
            <li><a href='https://www.tiktok.com/@ai.dev.community' target='_blank'>TikTok</a></li>
            <li><a href='https://www.linkedin.com/company/ai-dev-community/' target='_blank'>LinkedIn</a></li>
        </ul>
        <p>Feel free to reach out to us at <a href='mailto:aidevcommunity735@gmail.com'>aidevcommunity735@gmail.com</a>.</p>";

        $mail->send();
        
        // Success message and redirect
        echo 'Thank you for subscribing!';
        echo '<script>setTimeout(function(){ window.location.href = "index.php"; }, 2000);</script>';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo 'Please submit the form first.';
}
?>
