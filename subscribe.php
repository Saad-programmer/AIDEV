<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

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
        $mail->Body = '
<table width="100%" cellpadding="0" cellspacing="0" style="font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; background-color: #f4f6f8; padding: 40px 0;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.08);">
        
        <!-- Header / Hero -->
        <tr>
          <td align="center" style="background: linear-gradient(135deg, #111827, #1e293b); padding: 30px;">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSGLltnmJQu3egzehFZhxVF7U3f6b2d6zG6EQ&s" alt="AI Dev Community" style="max-width: 140px; display: block; margin-bottom: 15px;">
            <h1 style="color: #ffffff; font-size: 26px; margin: 0; font-weight: 600;">Welcome to AI Dev Community!</h1>
          </td>
        </tr>
        
        <!-- Body Content -->
        <tr>
          <td style="padding: 30px; text-align: center; color: #333;">
            <p style="font-size: 18px; line-height: 1.6; color: #555; margin-bottom: 20px;">
              You\'re now part of a vibrant network of learners, creators, and innovators.<br>
              Let\'s build the future — together.
            </p>
            <a href="#" style="display:inline-block; background: #111827; color: #fff; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-size: 16px; font-weight: 500;">
              Explore Resources
            </a>
          </td>
        </tr>

        <!-- Social Links -->
        <tr>
          <td style="padding: 0 30px 40px 30px; text-align: center;">
            <p style="font-size: 16px; color: #333; margin-bottom: 15px;">Follow us and stay connected:</p>
            
            <a href="https://www.instagram.com/aidev_communityfsbm" style="background-color:#E4405F; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin:5px; display:inline-block;">Instagram</a>
            <a href="https://www.facebook.com/profile.php?id=61552792641869" style="background-color:#1877F2; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin:5px; display:inline-block;">Facebook</a>
            <a href="https://api.whatsapp.com/send?phone=362" style="background-color:#25D366; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin:5px; display:inline-block;">WhatsApp</a>
            <a href="https://www.tiktok.com/@ai.dev.community" style="background-color:#000000; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin:5px; display:inline-block;">TikTok</a>
            <a href="https://www.linkedin.com/company/ai-dev-community/" style="background-color:#0A66C2; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; margin:5px; display:inline-block;">LinkedIn</a>
          </td>
        </tr>
        
        <!-- Footer -->
        <tr>
          <td style="background-color: #f4f6f8; padding: 20px; text-align: center; font-size: 12px; color: #777;">
            <p style="margin: 4px 0;">Need help? Contact us at <a href="mailto:aidevcommunity735@gmail.com" style="color: #111827; text-decoration: none;">aidevcommunity735@gmail.com</a></p>
            <p style="margin: 4px 0;">&copy; ' . date("Y") . ' AI Dev Community. All rights reserved.</p>
          </td>
        </tr>
        
      </table>
    </td>
  </tr>
</table>
';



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
