<?php
include "../controller/session_check.php";
include "../model/db.php";

if (isset($_POST["delete"])) {

    $id = (int)($_POST["id"] ?? 0);

    $mydb = new mydb();
    $conn = $mydb->openConn();

    if ($mydb->deleteStationById($conn, "manager_station", $id, $_SESSION["manager_id"])) {
        $_SESSION["flash"] = "Station deleted successfully.";
    } else {
        $_SESSION["flash"] = "Station could not be deleted.";
    }

    $mydb->closeConn($conn);
}

header("Location: ../view/stationlist.php");
exit();
?>
