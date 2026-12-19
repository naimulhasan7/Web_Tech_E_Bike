<?php include "../control/login_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ride Login</title>
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <header id="header">
        <h1>E-Ride Services</h1>
        <p>Ride Smart, Ride Safe!</p>
    </header>

    <nav class="navbar">
        <a href="home.php">Home</a>
        <a href="login.php" class="active">Login</a>
        <a href="managerregister.php">Register</a>
    </nav>

    <main class="container">

        <section class="login-card">

            <h2>Login Page</h2>
            <p class="subtitle">Login to your account.</p>

            <form id="loginForm" action="" method="post" novalidate>

                <label for="username">Username / Email:</label>
                <input type="text" id="username"
                       name="username"
                       placeholder="Enter your username or email"
                       value="<?php echo htmlspecialchars($usernameValue); ?>">
                <span class="error" id="usernameError"><?php echo $usernameError; ?></span>

                <label for="password">Password:</label>
                <input type="password" id="password"
                       name="password"
                       placeholder="Enter your password">
                <span class="error" id="passwordError"><?php echo $passwordError; ?></span>

                <label for="category">Category:</label>
                <select id="category" name="category">
                    <option value="">Select Category</option>
                    <option value="Admin" <?php if ($selectedCategory == "Admin") echo "selected"; ?>>Admin</option>
                    <option value="Customer" <?php if ($selectedCategory == "Customer") echo "selected"; ?>>Customer</option>
                    <option value="Manager" <?php if ($selectedCategory == "Manager") echo "selected"; ?>>Manager</option>
                    <option value="Maintenance Staff" <?php if ($selectedCategory == "Maintenance Staff") echo "selected"; ?>>Maintenance Staff</option>
                </select>
                <span class="error" id="categoryError"><?php echo $categoryError; ?></span>

                <label class="remember">
                    <input type="checkbox" name="remember" <?php if ($rememberChecked) echo "checked"; ?>>
                    Remember me
                </label>

                <button type="submit" name="submit">Login</button>

            </form>

            <p class="register-link">
                Don't have an account?
                <a href="managerregister.php">Register</a>
            </p>

        </section>

    </main>

    <footer>
        <p>&copy; 2026 E-Ride Services. All rights reserved.</p>
    </footer>

    <a href="home.php" class="home-fixed-btn">Back to Home</a>

    <script src="../js/login.js"></script>

</body>
</html>