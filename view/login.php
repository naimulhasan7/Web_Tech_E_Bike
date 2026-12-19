
<?php
if (($_POST["category"] ?? "") === "Manager") {
    include "../controller/login_control.php";
    $success = "";
} else {
    include "../controller/logincontrol.php";
}
if ($category === "" && isset($_GET["category"])) { $category = $_GET["category"]; }
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Ride Login</title>

    <link rel="stylesheet" href="../css/login.css">

</head>

<body>

    <!-- Header -->
    <header id="header">

        <h1>E-Ride Services</h1>

        <p>Ride Smart, Ride Safe!</p>

    </header>


    <!-- Navigation Bar -->
    <nav class="navbar">

        <a href="home.php">Home</a>

        <a href="login.php" class="active">Login</a>

        <a href="registration.php">Register</a>

    </nav>


    <!-- Main Section -->
    <main class="container">

        <section class="login-card">

            <h2>Login Page</h2>

            <p class="subtitle">
                Login to your account.
            </p>


            <!-- Login Form -->
            <form id="loginForm" action="" method="post" novalidate>


                <!-- Username / Email -->
                <label for="username">Username / Email:</label>

                <input type="text"
                       id="username"
                       name="username"
                       placeholder="Enter your email"
                       value="<?php echo htmlspecialchars($username); ?>">

                <span style="color:red;">
                    <?php echo $usernameError; ?>
                </span>


                <!-- Password -->
                <label for="password">Password:</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password">

                <span style="color:red;">
                    <?php echo $passwordError; ?>
                </span>


                <!-- Category -->
                <label for="category">Category:</label>

                <select id="category" name="category">

                    <option value="">Select Category</option>

                    <option value="Admin"
                    <?php if($category == "Admin") echo "selected"; ?>>
                        Admin
                    </option>

                    <option value="Customer"
                    <?php if($category == "Customer") echo "selected"; ?>>
                        Customer
                    </option>

                    <option value="Manager"
                    <?php if($category == "Manager") echo "selected"; ?>>
                        Manager
                    </option>

                    <option value="Maintenance Staff"
                    <?php if($category == "Maintenance Staff") echo "selected"; ?>>
                        Maintenance Staff
                    </option>

                </select>

                <span style="color:red;">
                    <?php echo $categoryError; ?>
                </span>


                <!-- Success Message -->
                <div id="message" style="color:green;">
                    <?php echo $success; ?>
                </div>


                <label><input type="checkbox" name="remember" value="1"> Remember me</label>

                <!-- Login Button -->
                <button type="submit" name="submit">
                    Login
                </button>


            </form>


            <!-- Registration Link -->
            <p class="register-link">

                Don't have an account?

                <a href="registration.php">Register</a>

            </p>


            <!-- Home Link -->
            <p class="home-link">

                <a href="home.php">Back to Home</a>

            </p>


        </section>

    </main>


    <!-- Footer -->
    <footer>

        <p>&copy; 2026 E-Ride Services. All rights reserved.</p>

    </footer>


<script src="../js/login.js"></script>
</body>
</html>
