<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.html");
    exit();

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Welcome <?php echo $_SESSION['full_name']; ?> 👋</h1>

<h3>Elderly Helping System Dashboard</h3>

<hr>

<h2>Create Help Request</h2>

<form action="api/create_request.php" method="POST">

    <input type="text" name="request_type" placeholder="Request Type" required>
    <br><br>

    <textarea name="description" placeholder="Describe your problem"></textarea>
    <br><br>

    <button type="submit">Send Help Request</button>

</form>

<hr>

<h2>Add Emergency Contact</h2>

<form action="api/add_contact.php" method="POST">

    <input type="text" name="contact_name" placeholder="Contact Name" required>
    <br><br>

    <input type="text" name="relationship" placeholder="Relationship" required>
    <br><br>

    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <br><br>

    <input type="email" name="email" placeholder="Email">
    <br><br>

    <button type="submit">Save Contact</button>

</form>

<br><br>

<a href="api/logout.php">Logout</a>

</body>
</html>