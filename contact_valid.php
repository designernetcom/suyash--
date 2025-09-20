<?php
// Turn on error reporting (disable in production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = "";

// === VALIDATION ===
if (!isset($_POST['name']) || trim($_POST['name']) == "") {
    $error .= "\nName is required";
} else {
    if (!preg_match('/^[a-zA-Z\s]+$/', $_POST['name'])) {
        $error .= "\nEnter a valid Name";
    }
}

if (!isset($_POST['email']) || trim($_POST['email']) == "") {
    $error .= "\nEmail Id is required";
} else {
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error .= "\nEnter a valid Email Id";
    }
}

if (!isset($_POST['phone']) || trim($_POST['phone']) == "") {
    $error .= "\nPhone number is required";
}

if (!isset($_POST['message']) || trim($_POST['message']) == "") {
    $error .= "\nMessage is required";
}

// === IF NO ERRORS ===
if ($error == "") {
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = "enquiryformnetcom@gmail.com";  // Your Gmail
        $mail->Password   = "wtglpiuuhfqjgfdu";             // App Password
        $mail->SMTPSecure = "ssl"; // or 'tls'
        $mail->Port       = 465;   // (for TLS use 587)

        // Sender & Receiver
        $mail->setFrom("asolepooja456@gmail.com", "Website Enquiry");
        $mail->addAddress("asolepooja456@gmail.com"); // Admin email (receiver)

        // Email Content
        $message_body  = "<html><body>";
        $message_body .= "<h2 style='color:#C50B33;'>Request For Contact Form</h2>";
        $message_body .= "<table border='1' cellspacing='0' cellpadding='8'>";
        $message_body .= "<tr><td><b>Full Name:</b></td><td>" . htmlspecialchars($_POST['name']) . "</td></tr>";
        $message_body .= "<tr><td><b>Email:</b></td><td>" . htmlspecialchars($_POST['email']) . "</td></tr>";
        $message_body .= "<tr><td><b>Phone:</b></td><td>" . htmlspecialchars($_POST['phone']) . "</td></tr>";
        $message_body .= "<tr><td><b>Message:</b></td><td>" . nl2br(htmlspecialchars($_POST['message'])) . "</td></tr>";
        $message_body .= "</table></body></html>";

        $mail->isHTML(true);
        $mail->Subject = "Suyash Automation & Controls - New Enquiry";
        $mail->Body    = $message_body;

        // Send to Admin
        if ($mail->send()) {
            echo "sent";
        } else {
            echo "Mail sending failed.";
        }

        // === Auto Reply to User ===
        $mail->clearAddresses();
        $mail->addAddress($_POST['email']);
        $mail->Subject = "Thank You for Contacting Us";
        $mail->Body    = "Thank you " . htmlspecialchars($_POST['name']) . ",\n\nWe will get back to you soon.\n\nRegards,\nSuyash Automation & Controls";
        $mail->isHTML(false);
        $mail->send();

    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }

} else {
    echo $error;
}
?>
