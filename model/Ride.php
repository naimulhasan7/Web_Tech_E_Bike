<?php
require_once 'dbConnect.php';

// Get single ride by ID
function getRide($rideId) {
    $conn = connect();
    $sql = "SELECT * FROM ride WHERE Ride_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rideId);
    $stmt->execute();
    $ride = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $ride;
}
?>
