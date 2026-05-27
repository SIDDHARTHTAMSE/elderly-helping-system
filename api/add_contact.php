<?php

session_start();

include "../config/db.php";

$user_id = $_SESSION['user_id'];

$contact_name = $_POST['contact_name'];
$relationship = $_POST['relationship'];
$phone_number = $_POST['phone_number'];
$email = $_POST['email'];

$sql = "INSERT INTO emergency_contacts
(user_id, contact_name, relationship, phone_number, email)

VALUES
('$user_id', '$contact_name', '$relationship', '$phone_number', '$email')";

if ($conn->query($sql) === TRUE) {

    echo "Emergency Contact Saved Successfully";

} else {

    echo "Error: " . $conn->error;

}

?>