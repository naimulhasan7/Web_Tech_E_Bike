<?php
include "auth.php";
include "../model/dp.php";
requireLogin();

$db = new mydb();
$conn = $db->openConn();
$id = $_SESSION["user_id"];
$errors = [];
$notice = "";
$pwErrors = [];
$pwNotice = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    $name      = trim($_POST["name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $mobile    = trim($_POST["mobile"] ?? "");
    $vehicle   = $_POST["vehicle"] ?? "";
    $pickup    = trim($_POST["pickup"] ?? "");
    $purpose   = $_POST["purpose"] ?? "";
    $emergency = trim($_POST["emergency"] ?? "");

    if (!preg_match("/^[a-zA-Z ]{2,}$/", $name)) $errors[] = "Enter a valid name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
    elseif ($db->emailExists($conn, "customer", $email, $id)) $errors[] = "Email is already used by another account.";
    if (!preg_match("/^01[0-9]{9}$/", $mobile)) $errors[] = "Mobile must be 11 digits.";
    if (!in_array($vehicle, ["Bike", "Scooter"], true)) $errors[] = "Select a vehicle.";
    if ($pickup === "") $errors[] = "Pickup area is required.";
    if (!in_array($purpose, ["University", "Office", "Personal"], true)) $errors[] = "Select travel purpose.";
    if (!preg_match("/^01[0-9]{9}$/", $emergency)) $errors[] = "Emergency number must be 11 digits.";

    if (!$errors) {
        $ok = $db->updateUserByID($conn, "customer", $name, $email, $mobile, $vehicle, $pickup, $purpose, $emergency, $id);
        if ($ok) {
            $notice = "Profile updated successfully.";
            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;
        } else {
            $notice = "Update failed.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
    $old = $_POST["old_password"] ?? "";
    $new = $_POST["new_password"] ?? "";
    $con = $_POST["confirm_password"] ?? "";

    $cur = $db->getUserByID($conn, "customer", $id)->fetch_assoc();
    if (!$cur || !password_verify($old, $cur["password"])) $pwErrors[] = "Current password is wrong.";
    if (strlen($new) < 6) $pwErrors[] = "New password must be at least 6 characters.";
    if ($new !== $con) $pwErrors[] = "New passwords do not match.";

    if (!$pwErrors) {
        $pwNotice = $db->updatePassword($conn, "customer", $id, $new) ? "Password changed successfully." : "Password change failed.";
    }
}

$r = $db->getUserByID($conn, "customer", $id);
$user = $r ? $r->fetch_assoc() : null;
?>
