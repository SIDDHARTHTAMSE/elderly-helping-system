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

<div class="sidebar">
    <h2>👴 Elderly Help</h2>

    <a class="active" href="dashboard.php">🏠 Dashboard</a>
    <a href="#help">🆘 Help Request</a>
    <a href="#contact">📞 Emergency Contact</a>
    <a href="admin.php">🛡️ Admin Panel</a>
    <a href="api/logout.php">🚪 Logout</a>
</div>

<div class="main">

    <h1>Welcome <?php echo $_SESSION['full_name']; ?> 👋</h1>

    <div class="card-container">

        <div class="card">
            <h3>Send Help Request</h3>
            <form action="api/create_request.php" method="POST">
                <input type="text" name="request_type" placeholder="Request Type" required>
                <textarea name="description" placeholder="Describe issue"></textarea>
                <button type="submit">Send</button>
            </form>
        </div>

        <div class="card">
            <h3>Add Emergency Contact</h3>
            <form action="api/add_contact.php" method="POST">
                <input type="text" name="contact_name" placeholder="Name" required>
                <input type="text" name="relationship" placeholder="Relation" required>
                <input type="text" name="phone_number" placeholder="Phone" required>
                <input type="email" name="email" placeholder="Email">
                <button type="submit">Save</button>
            </form>
        </div>

    </div>

</div>

</body>
</html>