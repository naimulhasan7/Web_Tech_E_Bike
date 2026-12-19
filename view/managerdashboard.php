<?php include "../controller/managerdashboard_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Manager Dashboard - E-Ride Services</title>
    <link rel="stylesheet" href="../css/manager.css">
</head>
<body>

    <?php $activePage = "dashboard"; include "managernav.php"; ?>

    <main class="page-wrapper">
        <div class="form-container wide" id="manager-form">
            <span class="role-badge">Station Manager</span>

            <h2>Welcome, <?php echo htmlspecialchars($fullname); ?></h2>
            <p class="subtitle">Station Manager Dashboard</p>

            <div class="card-grid">
                <a href="managerprofile.php" class="dash-card">My Profile</a>
                <a href="stationlist.php" class="dash-card">My Stations</a>
                <a href="stationadd.php" class="dash-card">Add New Station</a>
            </div>
        </div>
    </main>

</body>
</html>
