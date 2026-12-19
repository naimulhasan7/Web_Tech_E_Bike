<?php
include "../model/db.php";

$nameError=$blockError=$areaError=$capacityError=$confirmError=$hasError="";
$usernameError=$emailError=$passwordError=$dbError="";
if (isset($_POST["submit"])) {

    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $employeeId = trim($_POST["employee_id"] ?? "");
    $stationName = trim($_POST["station_name"] ?? "");
    $stationAddress = trim($_POST["station_address"] ?? "");
    $block = trim($_POST["block"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $capacity = trim($_POST["station_capacity"] ?? "");
    $staffCount = trim($_POST["staff_count"] ?? "");
    $shift = $_POST["shift"] ?? "";

    $mydb = new mydb();
    $conn = $mydb->openConn();

    // Rule 1: Name must be at least 4 characters
    if (empty($name)) {
        $nameError = "Name cannot be empty.";
        $hasError=1;
    } elseif (strlen($name) < 4) {
        $nameError = "Name must be at least 4 characters long.";
        $hasError=1;
    }

    // Rule 2: Block must be alphanumeric (letters and digits, e.g. 4B)
    if (empty($block)) {
        $blockError = "Block cannot be empty.";
        $hasError=1;
    } elseif (!preg_match("/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/", $block)) {
        $blockError = "Block must be in alphanumeric format.";
        $hasError=1;
    }

    // Rule 3: Area must be at least 3 characters
    if (empty($area)) {
        $areaError = "Area cannot be empty.";
        $hasError=1;
    } elseif (strlen($area) < 3) {
        $areaError = "Area name must be at least 3 characters.";
        $hasError=1;
    }

    // Rule 4: Station Capacity must be between 1 and 100
    if ($capacity === "") {
        $capacityError = "Station capacity cannot be empty.";
        $hasError=1;
    } elseif (!ctype_digit($capacity) || $capacity < 1 || $capacity > 100) {
        $capacityError = "Station capacity must be between 1 and 100.";
        $hasError=1;
    }

    // Rule 5: Confirm password must match password
    if (empty($confirmPassword)) {
        $confirmError = "Confirm password cannot be empty.";
        $hasError=1;
    } elseif (strcmp($password, $confirmPassword) != 0) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    // Login e lagbe, tai username / email / password o dorkar
    if (empty($username)) {
        $usernameError = "Username cannot be empty.";
        $hasError=1;
    } elseif ($mydb->isTaken($conn, "manager", "username", $username)) {
        $usernameError = "This username is already taken.";
        $hasError=1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError=1;
    } elseif ($mydb->isTaken($conn, "manager", "email", $email)) {
        $emailError = "This email is already registered.";
        $hasError=1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    }

    if (empty($hasError)) {

        // optional fields: faka thakle NULL hishebe jabe
        $dobValue = null;
        if ($dob !== "") {
            $parts = explode("-", $dob);
            if (count($parts) == 3 && checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                $dobValue = $dob;
            }
        }
        $staffValue = ($staffCount !== "" && ctype_digit($staffCount)) ? (int)$staffCount : null;
        if (!in_array($shift, ["morning", "evening", "night"], true)) {
            $shift = null;
        }

        $conn->begin_transaction();

        $managerId = $mydb->insertManager($conn, "manager", $name, $email, $phone, $dobValue,
            $username, password_hash($password, PASSWORD_DEFAULT), $employeeId, $staffValue, $shift);
        $ok = ($managerId !== false);

        // Registration form er station er tothyo diye prothom station
        if ($ok && $stationName !== "") {
            $ok = $mydb->insertStation($conn, "manager_station", $managerId, $stationName, $stationAddress, $block, $area, (int)$capacity);
        }

        if ($ok) {
            $conn->commit();
            $mydb->closeConn($conn);
            header("Location: ../view/submit.php");
            exit();
        } else {
            $conn->rollback();
            $dbError = "Registration failed. Please try again.";
        }
    }

    $mydb->closeConn($conn);
}
?>
