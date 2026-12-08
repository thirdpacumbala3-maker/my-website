<?php
require __DIR__ . "/includes/app.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_token();
    $u = query("SELECT * FROM users WHERE username = ?", [strtolower(trim($_POST["username"] ?? ""))])->fetch();
    if ($u && password_verify($_POST["password"] ?? "", $u["password"])) {
        login($u["id"]);
        go($u["role"] === "staff" ? "admin.php" : "card.php");
    }
    $error = "Mali ang username o password.";
}
require __DIR__ . "/includes/header.php";
?>
<form class="panel" method="post">
  <h1>Log in</h1>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <?= token() ?>
  <label>Username<input name="username" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="btn">Pumasok</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>