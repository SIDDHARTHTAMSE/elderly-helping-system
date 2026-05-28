<?php

session_start();

include "../config/db.php";

$user_id = $_SESSION['user_id'];

$request_type = $_POST['request_type'];
$description = $_POST['description'];
$contact_number = $_POST['contact_number'];

$sql = "INSERT INTO help_requests
(user_id, request_type, description)

VALUES
('$user_id', '$request_type', '$description')";

if ($conn->query($sql) === TRUE) {

    echo "Help Request Sent Successfully";

} else {

    echo "Error: " . $conn->error;

}

?>