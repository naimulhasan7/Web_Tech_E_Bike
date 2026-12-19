<?php
// AJAX + JSON: logged-in customer's own account
include "auth.php";
include "../model/dp.php";
requireLoginJson();

$db = new mydb();
$conn = $db->openConn();
$row = $db->getUserByID($conn, "customer", $_SESSION["user_id"])->fetch_assoc();
$db->closeConn($conn);

if ($row) {
    echo json_encode(["status" => "success", "data" => cleanRow($row)]);
} else {
    echo json_encode(["status" => "error", "message" => "Account not found"]);
}
?>
