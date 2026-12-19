<?php
header("Content-Type: application/json");

include "../model/db.php";

$field = $_GET["field"] ?? "";
$value = trim($_GET["value"] ?? "");

if (!in_array($field, ["username", "email"], true) || $value === "") {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
    exit();
}

$mydb = new mydb();
$conn = $mydb->openConn();
$taken = $mydb->isTaken($conn, "manager", $field, $value);
$mydb->closeConn($conn);

if ($field === "username") {
    $message = $taken ? "This username is already taken." : "Username is available.";
} else {
    $message = $taken ? "This email is already registered." : "Email is available.";
}

echo json_encode([
    "success" => true,
    "field" => $field,
    "available" => !$taken,
    "message" => $message
]);
?>
