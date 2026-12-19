<header class="site-header">
    <div class="logo">E-Ride <span>Services</span></div>

    <nav class="navbar">
        <a href="home.php">Home</a>
        <a href="managerdashboard.php" class="<?php if ($activePage == "dashboard") echo "active"; ?>">Dashboard</a>
        <a href="managerprofile.php" class="<?php if ($activePage == "profile") echo "active"; ?>">Profile</a>
        <a href="stationlist.php" class="<?php if ($activePage == "stations") echo "active"; ?>">My Stations</a>
        <a href="stationadd.php" class="<?php if ($activePage == "add") echo "active"; ?>">Add Station</a>
        <a href="../controller/logout_control.php">Logout</a>
    </nav>
</header>
