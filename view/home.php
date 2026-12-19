<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Ride Services - Home</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>

    <!-- Header -->
    <header id="header">
        <h1>E-Ride Services</h1>
        <h3>Eco-friendly E-Bike Rental Platform</h3>
    </header>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <a href="home.php" class="active">Home</a>
        <a href="#about">About Us</a>
        <a href="#services">Our Services</a>
        <a href="#categories">Categories</a>
        <?php if (isset($_SESSION["manager_id"])) { ?>
            <a href="managerdashboard.php">Dashboard</a>
            <a href="../control/logout_control.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="managerregister.php">Register</a>
        <?php } ?>
    </nav>

    <!-- Main Content -->
    <main class="container">

        <!-- Welcome Section -->
        <section class="welcome">
            <h2>Welcome to E-Ride Services</h2>

            <p>
                E-Ride Services is a web-based platform for renting
                electric bikes and scooters.
            </p>

            <p>
                Our goal is to provide an affordable and eco-friendly
                transportation solution for students and office workers.
            </p>

            <p>
                Users can rent electric bikes from designated stations
                and pay according to their ride time.
            </p>

            <a href="login.php" class="btn">Get Started</a>
        </section>

        <!-- User Categories -->
        <section id="categories" class="content-card">
            <h2>Choose Your Category</h2>

            <div class="category-grid">
                <a href="login.php?category=Admin" class="category-card">
                    <h3>Admin</h3>
                    <p>Manage the whole platform.</p>
                </a>
                <a href="login.php?category=Customer" class="category-card">
                    <h3>Customer</h3>
                    <p>Rent and ride e-bikes.</p>
                </a>
                <a href="login.php?category=Manager" class="category-card">
                    <h3>Station Manager</h3>
                    <p>Manage stations and vehicles.</p>
                </a>
                <a href="login.php?category=Maintenance Staff" class="category-card">
                    <h3>Maintenance Staff</h3>
                    <p>Keep vehicles in working order.</p>
                </a>
            </div>
        </section>

        <!-- About Us -->
        <section id="about" class="content-card">
            <h2>About Us</h2>

            <p>
                E-Ride Services provides a simple way to rent electric
                bikes for short-distance travel in Bashundhara R/A, Dhaka.
            </p>
        </section>

        <!-- Our Services -->
        <section id="services" class="content-card">
            <h2>Our Services</h2>

            <div class="table-container">
                <table>
                    <tr>
                        <th>Service</th>
                        <th>Description</th>
                    </tr>

                    <tr>
                        <td>E-Bike Rental</td>
                        <td>Book an electric bike for your ride.</td>
                    </tr>

                    <tr>
                        <td>Ride Management</td>
                        <td>Start and complete your ride.</td>
                    </tr>

                    <tr>
                        <td>Ride Payment</td>
                        <td>Pay for your ride.</td>
                    </tr>

                    <tr>
                        <td>Station Management</td>
                        <td>Manage station information and vehicle availability.</td>
                    </tr>
                </table>
            </div>
        </section>

        <!-- Get Started -->
        <section class="get-started">
            <h2>Get Started</h2>

            <p>Already have an account?</p>
            <a href="login.php" class="btn">Login Here</a>

            <p>Want to create a Station Manager account?</p>
            <a href="managerregister.php" class="btn">
                Station Manager Registration
            </a>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>E-Ride Services - Eco-friendly E-Bike Rental Platform</p>
        <p>&copy; 2026 E-Ride Services. All rights reserved.</p>
    </footer>

    <!-- Fixed Top Button -->
    <a href="#header" class="top-btn">&uarr; Top</a>

</body>
</html>