<?php
$nameError=$blockError=$areaError=$capacityError=$confirmError=$hasError="";
if (isset($_POST["submit"])) {

    $name = trim($_POST["fullname"] ?? "");
    $block = trim($_POST["block"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $capacity = trim($_POST["station_capacity"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Rule 1: Name must be at least 4 characters
    if (empty($name)) {
        $nameError = "Name cannot be empty.";
        $hasError=1;
    } elseif (strlen($name) < 4) {
        $nameError = "Name must be at least 4 characters long.";
        $hasError=1;
    }

    // Rule 2: Block must be alphanumeric (letters and digits, e.g. 4B)
    if (empty($block)) {
        $blockError = "Block cannot be empty.";
        $hasError=1;
    } elseif (!preg_match("/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/", $block)) {
        $blockError = "Block must be in alphanumeric format.";
        $hasError=1;
    }

    // Rule 3: Area must be at least 3 characters
    if (empty($area)) {
        $areaError = "Area cannot be empty.";
        $hasError=1;
    } elseif (strlen($area) < 3) {
        $areaError = "Area name must be at least 3 characters.";
        $hasError=1;
    }

    // Rule 4: Station Capacity must be between 1 and 100
    if ($capacity === "") {
        $capacityError = "Station capacity cannot be empty.";
        $hasError=1;
    } elseif (!ctype_digit($capacity) || $capacity < 1 || $capacity > 100) {
        $capacityError = "Station capacity must be between 1 and 100.";
        $hasError=1;
    }

    // Rule 5: Confirm password must match password
    if (empty($confirmPassword)) {
        $confirmError = "Confirm password cannot be empty.";
        $hasError=1;
    } elseif (strcmp($password, $confirmPassword) != 0) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    if (empty($hasError)) {

      header("Location: ../view/submit.php");
    }
}
?>
