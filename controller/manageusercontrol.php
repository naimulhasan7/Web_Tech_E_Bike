<?php
// CONTROLLER: list / search / filter / delete customers (Read, Search, Delete)
include "auth.php";
include "../model/dp.php";
requireLogin();

$db = new mydb();
$conn = $db->openConn();
$table = "customer";
$notice = "";

// Delete: a customer can only delete his/her own account
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    if ((int)$_POST["delete_id"] === $_SESSION["user_id"]) {
        if ($db->deleteUserByID($conn, $table, $_SESSION["user_id"])) {
            $_SESSION = [];
            session_destroy();
            header("Location: login.php");
            exit;
        }
        $notice = "Delete failed.";
    } else {
        $notice = "You can delete only your own account.";
    }
}

if (isset($_GET["name"]) && trim($_GET["name"]) !== "") {
    $result = $db->searchUserByName($conn, $table, trim($_GET["name"]));
} elseif (isset($_GET["email"]) && trim($_GET["email"]) !== "") {
    $result = $db->searchUserByEmail($conn, $table, trim($_GET["email"]));
} elseif (isset($_GET["vehicle"]) && in_array($_GET["vehicle"], ["Bike", "Scooter"], true)) {
    $result = $db->filterUserByVehicle($conn, $table, $_GET["vehicle"]);
} else {
    $result = $db->getAllUsers($conn, $table);
}
$total = $db->countUsers($conn, $table);
?>
