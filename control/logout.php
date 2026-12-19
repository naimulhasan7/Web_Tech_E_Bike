<?php
include "auth.php";
$_SESSION = [];
session_destroy();
setcookie("eride_last_visit", "", time() - 3600, "/");
header("Location: ../view/login.php");
exit;
?>
