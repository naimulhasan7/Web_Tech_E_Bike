<?php
include "../controller/editusercontrol.php";
if (!$user) { die("Customer not found."); }
$vehicleNow = $_POST["vehicle"] ?? $user["vehicle"];
$purposeNow = $_POST["purpose"] ?? $user["travel_purpose"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../css/edituser.css">
</head>
<body>
<div class="box">
    <h2>Update Profile</h2>

    <?php
    foreach ($errors as $e) { echo "<p class='error'>" . htmlspecialchars($e) . "</p>"; }
    if ($notice != "") { echo "<p class='success'>" . htmlspecialchars($notice) . "</p>"; }
    ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>" required>

        <label>Mobile</label>
        <input type="text" name="mobile" value="<?php echo htmlspecialchars($_POST['mobile'] ?? $user['mobile']); ?>" required>

        <label>Vehicle</label>
        <select name="vehicle">
            <option value="Bike" <?php if ($vehicleNow == "Bike") echo "selected"; ?>>Bike</option>
            <option value="Scooter" <?php if ($vehicleNow == "Scooter") echo "selected"; ?>>Scooter</option>
        </select>

        <label>Pickup Area</label>
        <input type="text" name="pickup" value="<?php echo htmlspecialchars($_POST['pickup'] ?? $user['pickup_area']); ?>" required>

        <label>Purpose</label>
        <select name="purpose">
            <option value="University" <?php if ($purposeNow == "University") echo "selected"; ?>>University</option>
            <option value="Office" <?php if ($purposeNow == "Office") echo "selected"; ?>>Office</option>
            <option value="Personal" <?php if ($purposeNow == "Personal") echo "selected"; ?>>Personal</option>
        </select>

        <label>Emergency</label>
        <input type="text" name="emergency" value="<?php echo htmlspecialchars($_POST['emergency'] ?? $user['emergency']); ?>" required>

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <h2>Change Password</h2>
    <?php
    foreach ($pwErrors as $e) { echo "<p class='error'>" . htmlspecialchars($e) . "</p>"; }
    if ($pwNotice != "") { echo "<p class='success'>" . htmlspecialchars($pwNotice) . "</p>"; }
    ?>
    <form method="post">
        <label>Current Password</label>
        <input type="password" name="old_password" required>
        <label>New Password</label>
        <input type="password" name="new_password" required>
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>
        <button type="submit" name="change_password">Change Password</button>
    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="manageusers.php">Customer List</a>
</div>
</body>
</html>
