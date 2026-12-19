<?php
include "../controller/session_check.php";
include "../model/db.php";

$nameError=$emailError=$hasError="";
$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

$mydb = new mydb();
$conn = $mydb->openConn();
$manager = $mydb->getManagerById($conn, "manager", $_SESSION["manager_id"]);

$fullname = $manager["fullname"];
$email = $manager["email"];
$phone = $manager["phone"];
$dob = $manager["dob"];
$username = $manager["username"];
$employeeId = $manager["employee_id"];
$staffCount = $manager["staff_count"];
$shift = $manager["shift"];

if (isset($_POST["update"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $employeeId = trim($_POST["employee_id"] ?? "");
    $staffCount = trim($_POST["staff_count"] ?? "");
    $shift = $_POST["shift"] ?? "";

    if (empty($fullname)) {
        $nameError = "Name cannot be empty.";
        $hasError=1;
    } elseif (strlen($fullname) < 4) {
        $nameError = "Name must be at least 4 characters long.";
        $hasError=1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError=1;
    } elseif ($mydb->isTaken($conn, "manager", "email", $email, $_SESSION["manager_id"])) {
        $emailError = "This email is already registered.";
        $hasError=1;
    }

    if (empty($hasError)) {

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

        if ($mydb->updateManagerById($conn, "manager", $fullname, $email, $phone, $dobValue,
            $employeeId, $staffValue, $shift, $_SESSION["manager_id"])) {
            $_SESSION["fullname"] = $fullname;
            $_SESSION["flash"] = "Profile updated successfully.";
            $mydb->closeConn($conn);
            header("Location: ../view/managerprofile.php");
            exit();
        } else {
            $emailError = "Profile could not be updated.";
        }
    }
}

$mydb->closeConn($conn);
?>
