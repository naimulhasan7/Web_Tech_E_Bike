<?php
// AJAX + JSON: is this email already registered?
include "auth.php";
include "../model/dp.php";
header("Content-Type: application/json; charset=utf-8");

$email = trim($_GET["email"] ?? "");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email"]);
    exit;
}
$db = new mydb();
$conn = $db->openConn();
$exceptId = isLoggedIn() ? $_SESSION["user_id"] : 0;
$exists = $db->emailExists($conn, "customer", $email, $exceptId);
$db->closeConn($conn);
echo json_encode(["status" => "success", "exists" => $exists]);
?>
