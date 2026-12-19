<?php
include "../controller/session_check.php";
include "../model/db.php";

$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

$keyword = trim($_GET["keyword"] ?? "");

$mydb = new mydb();
$conn = $mydb->openConn();

if ($keyword !== "") {
    $stations = $mydb->searchStations($conn, "manager_station", $_SESSION["manager_id"], $keyword);
} else {
    $stations = $mydb->getStationsByManager($conn, "manager_station", $_SESSION["manager_id"]);
}

$mydb->closeConn($conn);
?>
