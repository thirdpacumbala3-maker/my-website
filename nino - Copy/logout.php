<?php
require __DIR__ . "/includes/app.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_token();
    $_SESSION = [];
    session_destroy();
}
go("index.php");