<?php
require __DIR__ . "/includes/app.php";
if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true)) exit("Bawal.");

$staff = query("SELECT id FROM users WHERE role = 'staff'")->fetch();
if (!$staff) {
    create_user("Staff", "staff-" . bin2hex(random_bytes(3)), bin2hex(random_bytes(8)), "staff");
    $staff = ["id" => $db->lastInsertId()];
}
login($staff["id"]);
go("admin.php");