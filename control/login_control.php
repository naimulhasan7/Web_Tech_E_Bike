<?php
$usernameError=$passwordError=$categoryError=$hasError="";
if (isset($_POST["submit"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = $_POST["category"] ?? "";

    if (empty($username)) {
        $usernameError = "Username or email cannot be empty.";
        $hasError=1;
    } elseif (str_contains($username, "@") && !filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $usernameError = "Enter a valid email address.";
        $hasError=1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    }

    if (empty($category)) {
        $categoryError = "Please select a user category.";
        $hasError=1;
    } elseif (!in_array($category, ["Admin", "Customer", "Manager", "Maintenance Staff"], true)) {
        $categoryError = "Invalid user category.";
        $hasError=1;
    }

    if (empty($hasError)) {

      header("Location: ../view/submit.php");
    }
}
?>
