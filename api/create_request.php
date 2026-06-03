<?php

session_start();

include "../config/db.php";

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$user_id = $_SESSION['user_id'];

$request_type = $_POST['request_type'];

$description = $_POST['description'];

$email = $_POST['email'];

$checkEmail = $conn->query("
    SELECT *
    FROM emergency_contacts
    WHERE user_id = '$user_id'
    AND email = '$email'
");

if ($checkEmail->num_rows == 0) {

    echo "
    <script>
        alert('This email is not in your Emergency Contacts. Please add it first.');
        window.location.href='../dashboard.php';
    </script>
    ";

    exit();
}

/* INSERT INTO DATABASE */

$sql = "INSERT INTO help_requests
(user_id, request_type, description, email)
VALUES
('$user_id', '$request_type', '$description', '$email')";

if ($conn->query($sql) === TRUE) {

    /* SEND EMAIL */

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = 'Email_Id';

        $mail->Password = 'Password';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        $mail->setFrom('Email_Id', 'Elderly Help System');

        $mail->addAddress($email);

        $mail->isHTML(true);

        $mail->Subject = '🚨 Emergency Help Alert';

        $mail->Body = "
            <h2>🚨 Emergency Alert</h2>

            <p><b>Help Request Type:</b> $request_type</p>

            <p><b>Description:</b> $description</p>

            <p>Please respond immediately.</p>
        ";

        $mail->send();

        echo 'Help Request Sent & Emergency Email Delivered 🚨';

    } catch (Exception $e) {

        echo 'Email could not be sent. Mailer Error: ' . $mail->ErrorInfo;
    }

} else {

    echo "Database Error: " . $conn->error;
}

?>