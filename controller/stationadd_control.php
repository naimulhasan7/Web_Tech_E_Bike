<?php
include "../controller/session_check.php";
include "../model/db.php";

$stationNameError=$blockError=$areaError=$capacityError=$hasError="";
$stationName=$stationAddress=$block=$area=$capacity="";

if (isset($_POST["add"])) {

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

        $mydb = new mydb();
        $conn = $mydb->openConn();
        $ok = $mydb->insertStation($conn, "manager_station", $_SESSION["manager_id"], $stationName,
            $stationAddress, $block, $area, (int)$capacity);
        $mydb->closeConn($conn);

        if ($ok) {
            $_SESSION["flash"] = "Station added successfully.";
            header("Location: ../view/stationlist.php");
            exit();
        } else {
            $stationNameError = "Station could not be added.";
        }
    }
}
?>
