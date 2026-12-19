<?php
// AJAX + JSON: live search by name / email, optional vehicle filter
include "auth.php";
include "../model/dp.php";
requireLoginJson();

$key = trim($_GET["searchkey"] ?? "");
$by = $_GET["by"] ?? "name";
$vehicle = $_GET["vehicle"] ?? "";

$db = new mydb();
$conn = $db->openConn();

if ($vehicle !== "" && in_array($vehicle, ["Bike", "Scooter"], true) && $key === "") {
    $result = $db->filterUserByVehicle($conn, "customer", $vehicle);
} elseif ($by === "email") {
    $result = $db->searchUserByEmail($conn, "customer", $key);
} else {
    $result = $db->searchUserByName($conn, "customer", $key);
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $row = cleanRow($row);
    if ($vehicle !== "" && $row["vehicle"] !== $vehicle) continue;
    $rows[] = $row;
}
echo json_encode(["status" => "success", "count" => count($rows), "data" => $rows]);
$db->closeConn($conn);
?>
