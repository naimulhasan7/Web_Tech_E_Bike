<?php
// Shared session helpers (Session + Cookie requirement)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    return isset($_SESSION["user_id"]);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireLoginJson()
{
    header("Content-Type: application/json; charset=utf-8");
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Please login first"]);
        exit;
    }
}

function cleanRow($row)
{
    unset($row["password"]);
    return $row;
}
?>
