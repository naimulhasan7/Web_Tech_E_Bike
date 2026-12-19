<?php
include "../control/auth.php";
include "../model/dp.php";
requireLogin();
$db = new mydb();
$conn = $db->openConn();
$total = $db->countUsers($conn, "users");
$byVehicle = $db->countByVehicle($conn, "users");
$counts = ["Bike" => 0, "Scooter" => 0];
while ($r = $byVehicle->fetch_assoc()) { $counts[$r["vehicle"]] = $r["total"]; }
$db->closeConn($conn);
$lastEmail = $_COOKIE["eride_last_email"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="manageusers.css">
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
    <a href="../control/logout.php">Logout</a>
</nav>
<main>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</h2>
    <p>Category: <b><?php echo htmlspecialchars($_SESSION["user_category"]); ?></b> |
       Email: <b><?php echo htmlspecialchars($_SESSION["user_email"]); ?></b> |
       Last login email cookie: <b><?php echo htmlspecialchars($lastEmail); ?></b></p>

    <table>
        <tr><th>Total Customers</th><th>Bike Users</th><th>Scooter Users</th></tr>
        <tr><td><?php echo $total; ?></td><td><?php echo $counts["Bike"]; ?></td><td><?php echo $counts["Scooter"]; ?></td></tr>
    </table>

    <h3>Quick actions</h3>
    <a class="btn" href="viewacout.php">View My Account</a>
    <a class="btn" href="edituser.php">Edit Profile</a>
    <a class="btn" href="searchuser.php">Search Customers</a>
    <a class="btn" href="manageusers.php">Manage Customers</a>
</main>
</body>
</html>
