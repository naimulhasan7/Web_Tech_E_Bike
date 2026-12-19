
<?php
include "../controller/control.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Ride Customer Registration</title>

    <link rel="stylesheet" href="../css/registration.css">
</head>

<body>

    <!-- Header -->
    <header id="header">
        <h1>E-Ride service</h1>
        <p>Ride Smart, Ride Safe!</p>
    </header>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="home.php">Home</a>
        <a href="login.php">Login</a>
        <a href="registration.php" class="active">Register</a>
    </nav>

    <!-- Main Section -->
    <main class="container">

        <section class="form-card">

            <h2>Customer Registration</h2>

            <p class="subtitle">
                Register for a comfortable ride!
            </p>
            

            <form id="registrationForm" action="" method="post" novalidate>
                

                <!-- Personal Details -->
                <fieldset>

                    <legend>Personal Details</legend>

                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name"
                           placeholder="Enter your full name">

                    <span style="color:red;">
                        <?php echo $nameError; ?>
                    </span>
                    <br><br>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email"
                           placeholder="Enter your email">

                    <span style="color:red;">
                        <?php echo $emailError; ?>
                    </span>
                    <span id="emailStatus"></span>
                    <br><br>

                    <label for="mobile">Mobile Number:</label>
                    <input type="tel" id="mobile" name="mobile"
                           placeholder="Enter mobile number">

                    <span style="color:red;">
                        <?php echo $mobileError; ?>
                    </span>
                    <br><br>

                </fieldset>

                <!-- Ride Information -->
                <fieldset>

                    <legend>Ride Information</legend>

                    <label>Preferred Vehicle:</label>

                    <div class="radio-group">

                        <label>
                            <input type="radio" name="vehicle" value="Bike">
                            E-Bike
                        </label>

                        <label>
                            <input type="radio" name="vehicle" value="Scooter">
                            E-Scooter
                        </label>

                    </div>

                    <span style="color:red;">
                        <?php echo $vehicleError; ?>
                    </span>
                    <br><br>

                    <label for="pickup">Pickup Area:</label>
                    <input type="text" id="pickup" name="pickup"
                           placeholder="Enter pickup area">

                    <span style="color:red;">
                        <?php echo $pickupError; ?>
                    </span>
                    <br><br>

                    <label for="purpose">Travel Purpose:</label>

                    <select id="purpose" name="purpose">

                        <option value="">Select Purpose</option>
                        <option value="University">University</option>
                        <option value="Office">Office</option>
                        <option value="Personal">Personal</option>

                    </select>

                    <span style="color:red;">
                        <?php echo $purposeError; ?>
                    </span>
                    <br><br>

                </fieldset>

                <!-- Account and Safety -->
                <fieldset>

                    <legend>Account &amp; Safety</legend>

                    <label for="emergency">Emergency Contact:</label>
                    <input type="tel" id="emergency" name="emergency"
                           placeholder="Emergency contact number">

                    <span style="color:red;">
                        <?php echo $emergencyError; ?>
                    </span>
                    <br><br>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"
                           placeholder="Create password">

                    <span style="color:red;">
                        <?php echo $passwordError; ?>
                    </span>
                    <br><br>

                    <label for="confirm">Confirm Password:</label>
                    <input type="password" id="confirm" name="confirm"
                           placeholder="Confirm password">

                    <span style="color:red;">
                        <?php echo $confirmError; ?>
                    </span>
                    <br><br>

                </fieldset>

                <!-- Terms and Conditions -->
                <div class="terms">

                    <input type="checkbox" id="terms" name="terms">

                    <label for="terms">
                        I agree to Terms &amp; Conditions.
                    </label>

                    <br>

                    <span style="color:red;">
                        <?php echo $termsError; ?>
                    </span>

                </div>

                <!-- Success Message -->
                <div id="message">

                    <?php
                    if (!empty($success)) {
                        echo "<p style='color:green;'>$success</p>";
                    }
                    ?>

                </div>

                <!-- Buttons -->
                <div class="button-group">

                    <button type="submit" id="registerBtn">
                        Register
                    </button>

                    <button type="reset" class="clear-btn" id="clearBtn">
                        Clear
                    </button>

                </div>

                <!-- Login Link -->
                <p class="login-link">
                    Already have an account?
                    <a href="login.php">Login Here</a>
                </p>

            </form>

        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 E-Ride Services. All rights reserved.</p>
    </footer>

<script src="../js/registration.js"></script>
</body>
</html>
