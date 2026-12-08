<?php
session_start();
require __DIR__ . "/data.php";

$db = new PDO("sqlite:" . __DIR__ . "/../database/tindahan.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'customer',
    code TEXT NOT NULL UNIQUE,
    referred_by INTEGER,
    referral_paid INTEGER NOT NULL DEFAULT 0,
    stamps INTEGER NOT NULL DEFAULT 0,
    rewards INTEGER NOT NULL DEFAULT 0
)");

function e($text) { return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8"); }

function query($sql, $params = []) {
    global $db;
    $st = $db->prepare($sql);
    $st->execute($params);
    return $st;
}

function user() {
    if (empty($_SESSION["uid"])) return null;
    return query("SELECT * FROM users WHERE id = ?", [$_SESSION["uid"]])->fetch() ?: null;
}

function go($page) { header("Location: $page"); exit; }

function token() {
    if (empty($_SESSION["token"])) $_SESSION["token"] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="token" value="' . $_SESSION["token"] . '">';
}

function check_token() {
    if (!hash_equals($_SESSION["token"] ?? "", $_POST["token"] ?? "")) exit("Expired na ang form. I-refresh ang page.");
}

function create_user($name, $username, $password, $role = "customer", $referrer = null) {
    query("INSERT INTO users (name, username, password, role, code, referred_by) VALUES (?, ?, ?, ?, ?, ?)",
        [$name, $username, password_hash($password, PASSWORD_DEFAULT), $role, strtoupper(bin2hex(random_bytes(3))), $referrer]);
}

function login($id) {
    session_regenerate_id(true);
    $_SESSION["uid"] = $id;
}

date_default_timezone_set("Asia/Manila");
$db->exec("CREATE TABLE IF NOT EXISTS history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    code TEXT NOT NULL,
    action TEXT NOT NULL,
    created_at TEXT NOT NULL
)");

function add_history($customer, $action) {
    query("INSERT INTO history (name, code, action, created_at) VALUES (?, ?, ?, ?)",
        [$customer["name"], $customer["code"], $action, date("Y-m-d H:i:s")]);
}