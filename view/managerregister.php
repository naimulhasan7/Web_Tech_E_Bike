<?php include "../controller/managerregister_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Manager Registration - E-Ride Services</title>
    <link rel="stylesheet" href="../css/manager.css">
</head>
<body>

    <header class="site-header">
        <div class="logo">E-Ride <span>Services</span></div>

        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="login.php">Login</a>
            <a href="managerregister.php" class="active">Register</a>
        </nav>
    </header>

    <main class="page-wrapper">
        <div class="form-container" id="manager-form">
            <span class="role-badge">Station Manager</span>

            <h2>Station Manager Registration</h2>
            <p class="subtitle">Create your Station Manager account.</p>

            <div id="successMessage" class="success-message"></div>
            <span class="error"><?php echo $dbError; ?></span>

            <form id="registerForm" action="" method="post" novalidate>
                <table class="form-table" cellpadding="5">

                    <tr>
                        <td class="label-col"><label for="fullname">Full Name</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="fullname" name="fullname">
                            <span class="error" id="nameError"><?php echo $nameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="email">Email</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="email" id="email" name="email">
                            <span class="error" id="emailError"><?php echo $emailError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="phone">Phone Number</label></td>
                        <td class="colon">:</td>
                        <td><input type="tel" id="phone" name="phone"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="dob">Date of Birth</label></td>
                        <td class="colon">:</td>
                        <td><input type="date" id="dob" name="dob"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="username">Username</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="username" name="username">
                            <span class="error" id="usernameError"><?php echo $usernameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="password">Password</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="password" id="password" name="password">
                            <span class="error" id="passwordError"><?php echo $passwordError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="confirm_password">Confirm Password</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="password" id="confirm_password" name="confirm_password">
                            <span class="error" id="confirmError"><?php echo $confirmError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="employee_id">Employee ID</label></td>
                        <td class="colon">:</td>
                        <td><input type="text" id="employee_id" name="employee_id"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="station_name">Station Name</label></td>
                        <td class="colon">:</td>
                        <td><input type="text" id="station_name" name="station_name"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="station_address">Station Address</label></td>
                        <td class="colon">:</td>
                        <td><textarea id="station_address" name="station_address" rows="2"></textarea></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="block">Block</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="block" name="block" placeholder="e.g., 4B">
                            <span class="error" id="blockError"><?php echo $blockError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="area">Area</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="area" name="area">
                            <span class="error" id="areaError"><?php echo $areaError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="station_capacity">Station Capacity (vehicles)</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="number" id="station_capacity" name="station_capacity">
                            <span class="error" id="capacityError"><?php echo $capacityError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="staff_count">Number of Staff</label></td>
                        <td class="colon">:</td>
                        <td><input type="number" id="staff_count" name="staff_count"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="shift">Shift Timing</label></td>
                        <td class="colon">:</td>
                        <td>
                            <select id="shift" name="shift">
                                <option value="">-- Select Shift --</option>
                                <option value="morning">Morning</option>
                                <option value="evening">Evening</option>
                                <option value="night">Night</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <div class="button-row">
                                <button type="submit" name="submit" class="btn btn-primary">Register</button>
                                <button type="reset" id="resetBtn" class="btn btn-secondary">Clear</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </form>

            <p class="login-text">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </main>

    <a href="home.php" class="home-fixed-btn">Back to Home</a>
    <script src="../js/manager.js"></script>
    <script src="../js/availability.js"></script>
</body>
</html>