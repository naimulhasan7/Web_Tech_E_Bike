<?php
include "auth.php";
include "../model/dp.php";
requireLogin();
$db = new mydb();
$conn = $db->openConn();
$total = $db->countUsers($conn, "customer");
$byVehicle = $db->countByVehicle($conn, "customer");
$counts = ["Bike" => 0, "Scooter" => 0];
while ($r = $byVehicle->fetch_assoc()) { $counts[$r["vehicle"]] = $r["total"]; }
$db->closeConn($conn);
$lastEmail = $_COOKIE["eride_last_email"] ?? "";
?>
