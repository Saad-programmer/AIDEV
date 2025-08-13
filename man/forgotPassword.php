<?php
error_reporting(0);
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include('assets/config.php');

$response = array();

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if the email exists in the database
    $query = "SELECT `password` FROM `users` WHERE `email` = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $password = $row['password']; // Ensure passwords are stored in plaintext (not recommended)

        // Send password via email
        $mail = getEmailObject($email, $password);

        try {
            $mail->send();
            $response['status'] = 'success';
            $response['message'] = 'Password sent to your email.';
        } catch (Exception $e) {
            $response['status'] = 'error';
            $response['message'] = 'Failed to send email.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Email not found.';
    }

    mysqli_stmt_close($stmt);
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);

function getEmailObject($receiver, $password)
{
    require 'phpmailer/src/Exception.php';
    require 'phpmailer/src/PHPMailer.php';
    require 'phpmailer/src/SMTP.php';

    $title = 'Your Account Password';
    $message = "<h3>Password Recovery</h3><p>Your password is: <b>$password</b></p><p>Do not share this with anyone.</p>";

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'erp.schoolmanagementsystem@gmail.com';
    $mail->Password = 'whqbysomdhdjthvr'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('erp.schoolmanagementsystem@gmail.com', 'School Management');
    $mail->addAddress($receiver);

    $mail->isHTML(true);
    $mail->Subject = $title;
    $mail->Body = $message;

    return $mail;
}
?>
