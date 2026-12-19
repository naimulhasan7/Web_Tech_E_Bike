<?php
include "../controller/session_check.php";
include "../model/db.php";

$stationNameError=$blockError=$areaError=$capacityError=$hasError="";

$id = (int)($_GET["id"] ?? 0);

$mydb = new mydb();
$conn = $mydb->openConn();
$station = $mydb->getStationById($conn, "manager_station", $id, $_SESSION["manager_id"]);

if (!$station) {
    $mydb->closeConn($conn);
    $_SESSION["flash"] = "Station not found.";
    header("Location: ../view/stationlist.php");
    exit();
}

$stationName = $station["station_name"];
$stationAddress = $station["station_address"];
$block = $station["block"];
$area = $station["area"];
$capacity = $station["capacity"];

if (isset($_POST["update"])) {

    $stationName = trim($_POST["station_name"] ?? "");
    $stationAddress = trim($_POST["station_address"] ?? "");
    $block = trim($_POST["block"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $capacity = trim($_POST["station_capacity"] ?? "");

    if (empty($stationName)) {
        $stationNameError = "Station name cannot be empty.";
        $hasError=1;
    }

    if (empty($block)) {
        $blockError = "Block cannot be empty.";
        $hasError=1;
    } elseif (!preg_match("/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/", $block)) {
        $blockError = "Block must be in alphanumeric format.";
        $hasError=1;
    }

    if (empty($area)) {
        $areaError = "Area cannot be empty.";
        $hasError=1;
    } elseif (strlen($area) < 3) {
        $areaError = "Area name must be at least 3 characters.";
        $hasError=1;
    }

    if ($capacity === "") {
        $capacityError = "Station capacity cannot be empty.";
        $hasError=1;
    } elseif (!ctype_digit($capacity) || $capacity < 1 || $capacity > 100) {
        $capacityError = "Station capacity must be between 1 and 100.";
        $hasError=1;
    }

    if (empty($hasError)) {

        $ok = $mydb->updateStationById($conn, "manager_station", $stationName, $stationAddress,
            $block, $area, (int)$capacity, $id, $_SESSION["manager_id"]);

        if ($ok) {
            $mydb->closeConn($conn);
            $_SESSION["flash"] = "Station updated successfully.";
            header("Location: ../view/stationlist.php");
            exit();
        } else {
            $stationNameError = "Station could not be updated.";
        }
    }
}

$mydb->closeConn($conn);
?>
