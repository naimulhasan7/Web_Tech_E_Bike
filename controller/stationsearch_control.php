<?php
session_start();
header("Content-Type: application/json");

// AJAX request, tai redirect na kore JSON e error pathai
if (!isset($_SESSION["manager_id"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Please login first."]);
    exit();
}

include "../model/db.php";

$keyword = trim($_GET["keyword"] ?? "");

$mydb = new mydb();
$conn = $mydb->openConn();

if ($keyword !== "") {
    $rows = $mydb->searchStations($conn, "manager_station", $_SESSION["manager_id"], $keyword);
} else {
    $rows = $mydb->getStationsByManager($conn, "manager_station", $_SESSION["manager_id"]);
}

$mydb->closeConn($conn);

$stations = [];
foreach ($rows as $row) {
    $stations[] = [
        "id" => (int)$row["id"],
        "station_name" => $row["station_name"],
        "station_address" => $row["station_address"],
        "block" => $row["block"],
        "area" => $row["area"],
        "capacity" => (int)$row["capacity"]
    ];
}

echo json_encode([
    "success" => true,
    "count" => count($stations),
    "stations" => $stations
]);
?>
