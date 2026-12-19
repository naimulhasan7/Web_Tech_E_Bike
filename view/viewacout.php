<?php
include "../controller/auth.php";
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Account</title>
    <link rel="stylesheet" href="../css/manageusers.css">
</head>
<body>
<header><h1>E-Ride Services - Customer Area</h1></header>
<nav>
    <a href="home.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="viewacout.php">My Account</a>
    <a href="searchuser.php">Search</a>
    <a href="manageusers.php">Manage Customers</a>
    <a href="edituser.php">Edit Profile</a>
    <a href="../controller/logout.php">Logout</a>
</nav>
<main>
    <h2>My Account (loaded with AJAX + JSON)</h2>
    <table id="account"></table>
    <p id="info"></p>
    <a class="btn" href="edituser.php">Edit Profile</a>
</main>
<script src="../js/viewacout.js"></script>
</body>
</html>
