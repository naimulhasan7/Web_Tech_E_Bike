<?php
include "../controller/auth.php";
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Customers</title>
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
    <h2>Live Customer Search (AJAX + JSON)</h2>

    <select id="by">
        <option value="name">Search by name</option>
        <option value="email">Search by email</option>
    </select>
    <input type="text" id="searchkey" placeholder="Type to search...">
    <select id="vehicle">
        <option value="">All Vehicles</option>
        <option value="Bike">Bike</option>
        <option value="Scooter">Scooter</option>
    </select>

    <p id="info"></p>

    <table id="resultTable">
        <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Vehicle</th><th>Pickup</th><th>Purpose</th></tr>
        </thead>
        <tbody></tbody>
    </table>
</main>
<script src="../js/searchuser.js"></script>
</body>
</html>
