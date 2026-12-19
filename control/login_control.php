<?php
include "../model/db.php";

session_start();

$usernameError=$passwordError=$categoryError=$hasError="";

// Cookie: "Remember me" e save kora username
$rememberedUser = $_COOKIE["remember_username"] ?? "";
$rememberChecked = ($rememberedUser !== "");
$usernameValue = $rememberedUser;

// Home page theke ashle category age thekei select thakbe
$selectedCategory = $_POST["category"] ?? ($_GET["category"] ?? "");

if (isset($_POST["submit"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = $_POST["category"] ?? "";
    $usernameValue = $username;
    $rememberChecked = isset($_POST["remember"]);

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
    } elseif ($category !== "Manager") {
        $categoryError = "Login for this category is not available yet.";
        $hasError=1;
    }

    if (empty($hasError)) {

        $mydb = new mydb();
        $conn = $mydb->openConn();
        $manager = $mydb->checkLogin($conn, "manager", $username, $password);
        $mydb->closeConn($conn);

        if ($manager) {
            // Session
            session_regenerate_id(true);
            $_SESSION["manager_id"] = $manager["id"];
            $_SESSION["username"] = $manager["username"];
            $_SESSION["fullname"] = $manager["fullname"];

            // Cookie
            if (isset($_POST["remember"])) {
                setcookie("remember_username", $username, time() + (7 * 24 * 60 * 60), "/");
            } else {
                setcookie("remember_username", "", time() - 3600, "/");
            }

            header("Location: ../view/managerdashboard.php");
            exit();
        } else {
            $passwordError = "Invalid username/email or password.";
        }
    }
}
?>
