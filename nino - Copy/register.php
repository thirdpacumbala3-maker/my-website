<?php
require __DIR__ . "/includes/app.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_token();
    $name = trim($_POST["name"] ?? "");
    $username = strtolower(trim($_POST["username"] ?? ""));
    $password = $_POST["password"] ?? "";
    $code = strtoupper(trim($_POST["code"] ?? ""));
    $friend = $code ? query("SELECT id FROM users WHERE code = ? AND role = 'customer'", [$code])->fetchColumn() : null;

    if ($name === "" || $username === "" || strlen($password) < 8) $error = "Kumpletuhin ang form. Hindi bababa sa 8 characters ang password.";
    elseif ($code && !$friend) $error = "Walang ganyang referral code.";
    elseif (query("SELECT 1 FROM users WHERE username = ?", [$username])->fetch()) $error = "May gumagamit na ng username na iyan.";
    else {
        create_user($name, $username, $password, "customer", $friend ?: null);
        login($db->lastInsertId());
        go("card.php");
    }
}
require __DIR__ . "/includes/header.php";
?>
<form class="panel" method="post">
  <h1>Kumuha ng card</h1>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <?= token() ?>
  <label>Pangalan<input name="name" required value="<?= e($_POST["name"] ?? "") ?>"></label>
  <label>Username<input name="username" required value="<?= e($_POST["username"] ?? "") ?>"></label>
  <label>Password<input type="password" name="password" minlength="8" required></label>
  <label>Code ng kaibigan (kung meron)<input name="code" value="<?= e($_POST["code"] ?? "") ?>"></label>
  <button class="btn">Gumawa ng account</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>