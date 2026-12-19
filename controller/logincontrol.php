<?php
// CONTROLLER: login (Session + Cookie)
include "auth.php";
include "../model/dp.php";

$username = $category = "";
$usernameError = $passwordError = $categoryError = $success = "";

// Cookie: remember last used email
if (isset($_COOKIE["eride_last_email"])) {
    $username = $_COOKIE["eride_last_email"];
}

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = $_POST["category"] ?? "";

    if ($category === "Admin") {
        header("Location: adminlogin.php?role=Admin");
        exit;
    }

    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) $usernameError = "Enter a valid email address";
    if (strlen($password) < 6) $passwordError = "Password must be at least 6 characters";
    if (!in_array($category, ["Admin", "Customer", "Manager", "Maintenance Staff"], true))
        $categoryError = "Please select a category";

    if ($usernameError === "" && $passwordError === "" && $categoryError === "") {
        $db = new mydb();
        $conn = $db->openConn();
        $user = $db->loginUser($conn, "customer", $username, $password, $category);
        $db->closeConn($conn);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION["user_id"]       = (int)$user["id"];
            $_SESSION["user_name"]     = $user["name"];
            $_SESSION["user_email"]    = $user["email"];
            $_SESSION["user_category"] = $user["category"];

            setcookie("eride_last_email", $username, time() + 86400 * 7, "/");
            if (!empty($_POST["remember"])) {
                setcookie("eride_remember", "1", time() + 86400 * 7, "/");
            }
            header("Location: dashboard.php");
            exit;
        } else {
            $passwordError = "Email, password or category is incorrect";
        }
    }
}
?>
