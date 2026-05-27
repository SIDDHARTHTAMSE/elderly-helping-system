<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];

        header("Location: ../dashboard.php");

    } else {

        echo "Wrong Password";

    }

} else {

    echo "User Not Found";

}

?>