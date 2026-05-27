<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone_number = $_POST['phone_number'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $medical_condition = $_POST['medical_condition'];

    $sql = "INSERT INTO users 
    (full_name, email, password, phone_number, age, address, medical_condition)

    VALUES 
    ('$full_name', '$email', '$password', '$phone_number', '$age', '$address', '$medical_condition')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration Successful";
    } else {
        echo "SQL Error: " . $conn->error;
    }

} else {
    echo "Invalid Request";
}

?>