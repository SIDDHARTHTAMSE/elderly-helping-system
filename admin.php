<?php
session_start();
include "config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main">

    <h1>🛡️ Admin Dashboard</h1>

    <hr>

    <!-- HELP REQUESTS CARD -->
    <div class="card">

        <h2>📌 Help Requests</h2>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Type</th>
                <th>Description</th>
                <th>Email</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM help_requests");

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['request_id']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['request_type']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['email']}</td>
                </tr>";
            }
            ?>

        </table>

    </div>

    <hr>

    <!-- EMERGENCY CONTACTS CARD -->
    <div class="card">

        <h2>📞 Emergency Contacts</h2>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Name</th>
                <th>Relation</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>

            <?php
            $result2 = $conn->query("SELECT * FROM emergency_contacts");

            while($row = $result2->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['contact_id']}</td>
                    <td>{$row['user_id']}</td>
                    <td>{$row['contact_name']}</td>
                    <td>{$row['relationship']}</td>
                    <td>{$row['phone_number']}</td>
                    <td>{$row['email']}</td>
                </tr>";
            }
            ?>

        </table>

    </div>

</div>

</body>
</html>