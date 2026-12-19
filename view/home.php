<?php
include "../controller/auth.php";
// Cookie: remember last visit time
$lastVisit = $_COOKIE["eride_last_visit"] ?? "";
setcookie("eride_last_visit", date("d M Y, h:i A"), time() + 86400 * 30, "/");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ride Services - Home</title>
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>

<header id="header">
    <h1>E-Ride Services</h1>
    <h3>Ride Smart, Ride Safe!</h3>
</header>

<nav class="navbar">
    <a href="home.php" class="active">Home</a>
    <?php if (isLoggedIn()) { ?>
        <a href="dashboard.php">My Dashboard</a>
        <a href="manageusers.php">Manage Customers</a>
        <a href="../controller/logout.php">Logout (<?php echo htmlspecialchars($_SESSION["user_name"]); ?>)</a>
    <?php } else { ?>
        <a href="login.php?category=Customer">Customer</a>
        <a href="adminlogin.php?role=Admin">Admin</a>
        <a href="login.php?category=Manager">Manager</a>
        <a href="login.php?category=Maintenance Staff">Maintenance Staff</a>
        <a href="registration.php">Register</a>
        <a href="login.php">Login</a>
    <?php } ?>
</nav>

<main class="container">

    <section class="welcome">
        <h2>Welcome to E-Ride Services</h2>
        <div id="message"></div>
        <?php if ($lastVisit !== "") { ?>
            <p>Your last visit: <?php echo htmlspecialchars($lastVisit); ?></p>
        <?php } ?>
        <a class="btn" href="registration.php">Register as Customer</a>
        <a class="btn" href="managerregister.php">Register as Manager</a>
        <a class="btn" href="login.php">Login</a>
    </section>

    <section class="content-card">
        <h2>User Categories</h2>
        <div class="table-container">
            <table>
                <tr><th>Category</th><th>What they do</th><th>Go to</th></tr>
                <tr><td>Customer</td><td>Register, manage profile, search customers</td><td><a href="login.php?category=Customer">Customer Area</a></td></tr>
                <tr><td>Admin</td><td>Manage the whole system</td><td><a href="adminlogin.php?role=Admin">Admin Area</a></td></tr>
                <tr><td>Manager</td><td>Monitor rides and reports</td><td><a href="login.php?category=Manager">Manager Area</a></td></tr>
                <tr><td>Maintenance Staff</td><td>Maintain bikes and scooters</td><td><a href="login.php?category=Maintenance Staff">Staff Area</a></td></tr>
            </table>
        </div>
    </section>

</main>

<footer>
    <p>&copy; <span id="year"></span> E-Ride Services. All rights reserved.</p>
</footer>

<script src="../js/home.js"></script>
</body>
</html>
