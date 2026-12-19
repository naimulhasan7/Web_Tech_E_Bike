<?php
// CONTROLLER: customer registration (PHP validation + Create)
include "../model/dp.php";

$nameError = $emailError = $mobileError = $vehicleError = $pickupError = "";
$purposeError = $emergencyError = $passwordError = $confirmError = $termsError = $success = "";
$name = $email = $mobile = $vehicle = $pickup = $purpose = $emergency = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name      = trim($_POST["name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $mobile    = trim($_POST["mobile"] ?? "");
    $vehicle   = $_POST["vehicle"] ?? "";
    $pickup    = trim($_POST["pickup"] ?? "");
    $purpose   = $_POST["purpose"] ?? "";
    $emergency = trim($_POST["emergency"] ?? "");
    $password  = $_POST["password"] ?? "";
    $confirm   = $_POST["confirm"] ?? "";

    if ($name === "") {
        $nameError = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z ]{2,}$/", $name)) {
        $nameError = "Invalid name";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email";
    }

    if (!preg_match("/^01[0-9]{9}$/", $mobile)) {
        $mobileError = "Enter valid mobile number";
    }

    if ($vehicle != "Bike" && $vehicle != "Scooter") {
        $vehicleError = "Select a vehicle";
    }

    if ($pickup === "") {
        $pickupError = "Pickup area is required";
    }

    if (!in_array($purpose, ["University", "Office", "Personal"], true)) {
        $purposeError = "Select a purpose";
    }

    if (!preg_match("/^01[0-9]{9}$/", $emergency)) {
        $emergencyError = "Invalid emergency number";
    }

    if (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters";
    }

    if ($password !== $confirm) {
        $confirmError = "Password does not match";
    }

    if (!isset($_POST["terms"])) {
        $termsError = "Accept Terms and Conditions";
    }

    if ($nameError . $emailError . $mobileError . $vehicleError . $pickupError .
        $purposeError . $emergencyError . $passwordError . $confirmError . $termsError === "") {

        $db = new mydb();
        $conn = $db->openConn();

        if ($db->emailExists($conn, "customer", $email)) {
            $emailError = "This email is already registered";
        } else {
            $ok = $db->insertUsers($conn, "customer", $name, $email, $password, $mobile,
                                   $vehicle, $pickup, $purpose, $emergency, 1);
            $success = $ok ? "Registration Successful! You can login now." : "Registration Failed!";
            if ($ok) {
                $name = $email = $mobile = $vehicle = $pickup = $purpose = $emergency = "";
            }
        }
        $db->closeConn($conn);
    }
}
?>
