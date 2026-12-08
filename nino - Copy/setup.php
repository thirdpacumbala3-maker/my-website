<?php
// Paggawa ng unang staff account. Sa sariling computer lang ito gumagana.
require __DIR__ . "/includes/app.php";
if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true) || query("SELECT 1 FROM users WHERE role = 'staff'")->fetch()) go("index.php");
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_token();
    $username = strtolower(trim($_POST["username"] ?? ""));
    if ($username === "" || strlen($_POST["password"] ?? "") < 8) $error = "Maglagay ng username at password na 8 characters pataas.";
    elseif (query("SELECT 1 FROM users WHERE username = ?", [$username])->fetch()) $error = "May gumagamit na ng username na iyan.";
    else {
        create_user("Staff", $username, $_POST["password"], "staff");
        go("login.php");
    }
}
require __DIR__ . "/includes/header.php";
?>
<form class="panel" method="post">
  <h1>Gumawa ng staff account</h1>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <?= token() ?>
  <label>Username<input name="username" required></label>
  <label>Password<input type="password" name="password" minlength="8" required></label>
  <button class="btn">I-save</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>