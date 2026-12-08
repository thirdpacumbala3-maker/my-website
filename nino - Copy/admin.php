<?php
require __DIR__ . "/includes/app.php";
$staff = user();
if (!$staff || $staff["role"] !== "staff") go("login.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_token();
    $c = query("SELECT * FROM users WHERE id = ? AND role = 'customer'", [$_POST["id"] ?? 0])->fetch();
    $action = $_POST["action"] ?? "";

    if ($c && $action === "stamp" && $c["stamps"] < $kailangan) {
        query("UPDATE users SET stamps = stamps + 1 WHERE id = ?", [$c["id"]]);
        add_history($c, "Bumili (+1 tatak)");
        // Unang bili ng ni-refer: isang tatak sa nagdala
        if ($c["referred_by"] && !$c["referral_paid"]) {
            $paid = query("UPDATE users SET stamps = stamps + 1 WHERE id = ? AND stamps < ?", [$c["referred_by"], $kailangan])->rowCount();
            if ($paid) {
                query("UPDATE users SET referral_paid = 1 WHERE id = ?", [$c["id"]]);
                $nagdala = query("SELECT * FROM users WHERE id = ?", [$c["referred_by"]])->fetch();
                add_history($nagdala, "Nagdala ng kaibigan (+1 tatak)");
            }
        }
    } elseif ($c && $action === "unstamp" && $c["stamps"] > 0) {
        query("UPDATE users SET stamps = stamps - 1 WHERE id = ?", [$c["id"]]);
        add_history($c, "Binawasan (-1 tatak)");
    } elseif ($c && $action === "redeem" && $c["stamps"] >= $kailangan) {
        query("UPDATE users SET stamps = 0, rewards = rewards + 1 WHERE id = ?", [$c["id"]]);
        add_history($c, "Nag-claim ng reward");
    } elseif ($c && $action === "delete") {
        query("DELETE FROM users WHERE id = ?", [$c["id"]]);
        add_history($c, "Binura ang account");
    }
    go("admin.php?q=" . urlencode($_POST["q"] ?? ""));
}

$q = trim($_GET["q"] ?? "");
$list = query("SELECT * FROM users WHERE role = 'customer' AND (name LIKE ? OR code LIKE ?) ORDER BY name", ["%$q%", "%$q%"])->fetchAll();
require __DIR__ . "/includes/header.php";
?>
<h1>Mga customer</h1>
<p><a class="btn" href="history.php">Tingnan ang history</a></p><br>
<form class="search">
  <input name="q" placeholder="Hanapin ang pangalan o code" value="<?= e($q) ?>">
  <button class="btn">Hanapin</button>
</form>
<div class="scroll">
<table>
  <tr><th>Pangalan</th><th>Code</th><th>Tatak</th><th></th></tr>
  <?php foreach ($list as $c): $full = $c["stamps"] >= $kailangan; ?>
    <tr>
      <td><?= e($c["name"]) ?></td>
      <td class="code"><?= e($c["code"]) ?></td>
      <td><?= e($c["stamps"]) ?> / <?= $kailangan ?></td>
      <td>
        <form method="post">
          <?= token() ?>
          <input type="hidden" name="id" value="<?= e($c["id"]) ?>">
          <input type="hidden" name="q" value="<?= e($q) ?>">
          <button class="btn" name="action" value="<?= $full ? "redeem" : "stamp" ?>"><?= $full ? "I-claim ang reward" : "Tatakan" ?></button>
          <?php if ($c["stamps"] > 0): ?>
            <button class="btn" name="action" value="unstamp">Bawas tatak</button>
          <?php endif; ?>
          <button class="btn" name="action" value="delete">Burahin</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
<?php if (!$list): ?><p>Walang nahanap na customer.</p><?php endif; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>