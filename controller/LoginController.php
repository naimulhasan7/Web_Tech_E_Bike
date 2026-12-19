<?php
session_start();
require_once '../model/User.php';

$_SESSION['phoneErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['phone'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $phone = htmlspecialchars(trim($_POST['phone']));
    $rawPassword = isset($_POST['password']) ? $_POST['password'] : '';
    $password = trim($rawPassword);
    $loginAs = isset($_POST['loginAs']) ? htmlspecialchars(trim($_POST['loginAs'])) : 'Customer';
    $flag = true;

    if (empty($phone) || !preg_match('/^01[0-9]{9}$/', $phone)) {
        $flag = false;
        $_SESSION['phoneErrMsg'] = "Please enter a valid 11-digit phone number";
    } else {
        $_SESSION['phone'] = $phone;
    }

    if (empty($password)) {
        $flag = false;
        $_SESSION['passwordErrMsg'] = "Please fill up the password properly";
    }

    if ($flag) {
        $existingUser = getUser($phone);
        if (!$existingUser) {
            $_SESSION['globalErrMsg'] = "No account found with this phone number. Please register first.";
            header("Location: ../view/adminlogin.php?role=" . urlencode($loginAs));
            exit();
        }

        $storedHash = trim($existingUser['Password']);
        $passwordOk = password_verify($rawPassword, $storedHash) || password_verify($password, $storedHash);
        if (!$passwordOk) {
            $_SESSION['globalErrMsg'] = "Incorrect password. Please try again.";
            header("Location: ../view/adminlogin.php?role=" . urlencode($loginAs));
            exit();
        }

        if (strcasecmp(trim($existingUser['Role']), $loginAs) !== 0) {
            $_SESSION['globalErrMsg'] = "This phone number is registered as " . htmlspecialchars($existingUser['Role']) . ", not $loginAs. Please select " . htmlspecialchars($existingUser['Role']) . " to login.";
            header("Location: ../view/adminlogin.php?role=" . urlencode($existingUser['Role']));
            exit();
        }

        $user = $existingUser;
        $_SESSION['isLoggedIn'] = true;
        $_SESSION['phone'] = $user['Phone_Number'];
        $_SESSION['name'] = $user['Name'];
        $_SESSION['role'] = $user['Role'];

        if (isset($_POST['rememberMe'])) {
            setcookie("remembered_phone", $phone, time() + (86400 * 30), "/");
        } else {
            if (isset($_COOKIE['remembered_phone'])) {
                setcookie("remembered_phone", "", time() - 3600, "/");
            }
        }

        if ($user['Role'] === 'Admin') {
            header("Location: ../view/admin/dashboard.php");
        } elseif ($user['Role'] === 'Manager') {
            header("Location: ../view/login.php?category=Manager");
        } else {
            header("Location: ../view/login.php?category=Customer");
        }
        exit();
    } else {
        header("Location: ../view/adminlogin.php");
        exit();
    }
} else {
    $_SESSION['globalErrMsg'] = "Something went wrong.";
    header("Location: ../view/adminlogin.php");
    exit();
}
?>
