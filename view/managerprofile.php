<?php include "../controller/managerprofile_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - E-Ride Services</title>
    <link rel="stylesheet" href="../css/manager.css">
</head>
<body>

    <?php $activePage = "profile"; include "managernav.php"; ?>

    <main class="page-wrapper">
        <div class="form-container" id="manager-form">
            <span class="role-badge">Station Manager</span>

            <h2>My Profile</h2>
            <p class="subtitle">View and update your information.</p>

            <?php if ($flash !== "") { ?>
                <div class="flash"><?php echo htmlspecialchars($flash); ?></div>
            <?php } ?>

            <form id="profileForm" action="" method="post" novalidate>
                <table class="form-table" cellpadding="5">

                    <tr>
                        <td class="label-col"><label>Username</label></td>
                        <td class="colon">:</td>
                        <td><span class="static-value"><?php echo htmlspecialchars($username); ?></span></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="fullname">Full Name</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                            <span class="error" id="nameError"><?php echo $nameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="email">Email</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                            <span class="error" id="emailError"><?php echo $emailError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="phone">Phone Number</label></td>
                        <td class="colon">:</td>
                        <td><input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ""); ?>"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="dob">Date of Birth</label></td>
                        <td class="colon">:</td>
                        <td><input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob ?? ""); ?>"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="employee_id">Employee ID</label></td>
                        <td class="colon">:</td>
                        <td><input type="text" id="employee_id" name="employee_id" value="<?php echo htmlspecialchars($employeeId ?? ""); ?>"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="staff_count">Number of Staff</label></td>
                        <td class="colon">:</td>
                        <td><input type="number" id="staff_count" name="staff_count" value="<?php echo htmlspecialchars($staffCount ?? ""); ?>"></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="shift">Shift Timing</label></td>
                        <td class="colon">:</td>
                        <td>
                            <select id="shift" name="shift">
                                <option value="">-- Select Shift --</option>
                                <option value="morning" <?php if ($shift == "morning") echo "selected"; ?>>Morning</option>
                                <option value="evening" <?php if ($shift == "evening") echo "selected"; ?>>Evening</option>
                                <option value="night" <?php if ($shift == "night") echo "selected"; ?>>Night</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <div class="button-row">
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                                <a href="managerdashboard.php" class="btn btn-secondary">Back</a>
                            </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </main>

</body>
</html>
