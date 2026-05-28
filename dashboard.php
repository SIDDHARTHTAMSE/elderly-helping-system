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

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>👴 Elderly Help</h2>

        <a id="dashboardBtn" href="dashboard.php">🏠 Dashboard</a>

        <a id="helpBtn" href="#" onclick="showHelpRequest()">🆘 Help Request</a>

        <a id="emergencyBtn" href="#" onclick="showEmergencyContact()">📞 Emergency Contact</a>

        <a href="admin.php">🛡️ Admin Panel</a>

        <a href="api/logout.php">🚪 Logout</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <h1>
            Welcome <?php echo $_SESSION['full_name']; ?> 👋
        </h1>

<!-- IMAGE CONTAINER -->
<div class="image-container">

    <!-- TOP RIGHT BUTTONS -->
    <div class="top-bar">

        <a href="login.html" class="top-btn">Login</a>

        <a href="register.html" class="top-btn">Register</a>

    </div>

    <!-- CENTER IMAGE -->
    <div id="homeImage" class="center-image">

        <img src="assets/image/doctor.png" alt="Doctor Patient">

    </div>

</div>
        <!-- HELP REQUEST FORM -->
        <div id="helpRequest" style="display:none;">

            <div class="card">

                <h3>🆘 Send Help Request</h3>

                <form action="api/create_request.php" method="POST">

                    <input type="text"
                           name="request_type"
                           placeholder="Request Type"
                           required>

                    <textarea name="description"
                              placeholder="Describe your issue"></textarea>
                    <input type="text"
                        name="contact_number"
                        placeholder="Emergency Contact Number"
                        required>

                    <button type="submit">
                        Send Request
                    </button>

                </form>

            </div>

        </div>

        <!-- EMERGENCY CONTACT FORM -->
        <div id="emergencyContact" style="display:none;">

            <div class="card">

                <h3>📞 Add Emergency Contact</h3>

                <form action="api/add_contact.php" method="POST">

                    <input type="text"
                           name="contact_name"
                           placeholder="Contact Name"
                           required>

                    <input type="text"
                           name="relationship"
                           placeholder="Relationship"
                           required>

                    <input type="text"
                           name="phone_number"
                           placeholder="Phone Number"
                           required>

                    <input type="email"
                           name="email"
                           placeholder="Email">

                    <button type="submit">
                        Save Contact
                    </button>

                </form>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->
<script>

    function removeActive() {

        document.getElementById("dashboardBtn").classList.remove("active");
    
        document.getElementById("helpBtn").classList.remove("active");

        document.getElementById("emergencyBtn").classList.remove("active");
    }

    function showHelpRequest() {

        removeActive();

        document.getElementById("helpBtn").classList.add("active");

        document.getElementById("homeImage").style.display = "none";

        document.getElementById("helpRequest").style.display = "flex";

        document.getElementById("emergencyContact").style.display = "none";

        document.querySelector(".top-bar").style.display = "none";
    }

    function showEmergencyContact() {

        removeActive();

        document.getElementById("emergencyBtn").classList.add("active");

        document.getElementById("homeImage").style.display = "none";

        document.getElementById("helpRequest").style.display = "none";

        document.getElementById("emergencyContact").style.display = "flex";

        document.querySelector(".top-bar").style.display = "none";
    }

    </script>
</body>

</html>