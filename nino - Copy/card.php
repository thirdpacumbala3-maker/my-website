<?php
require __DIR__ . "/includes/app.php";
$u = user();
if (!$u) go("login.php");
if ($u["role"] === "staff") go("admin.php");
require __DIR__ . "/includes/header.php";
?>
<h1>Kumusta, <?= e($u["name"]) ?></h1>
<section class="loyalty">
  <div class="loyalty-head"><span>Suki card</span><span><?= e($u["stamps"]) ?> / <?= $kailangan ?></span></div>
  <div class="card">
    <?php for ($i = 1; $i <= $kailangan; $i++): ?>
      <div class="stamp <?= $i <= $u["stamps"] ? "puno" : "" ?>"><?= $i <= $u["stamps"] ? "SUKI" : $i ?></div>
    <?php endfor; ?>
  </div>
  <p><?= $u["stamps"] >= $kailangan ? "Puno na. Ipakita ito sa counter para sa libreng Milk Tea." : ($kailangan - $u["stamps"]) . " tatak na lang bago ang libreng Milk Tea." ?></p>
</section>
<p>Ang code mo: <strong class="code"><?= e($u["code"]) ?></strong></p>
<p>Na-claim na reward: <?= e($u["rewards"]) ?></p>
<?php require __DIR__ . "/includes/footer.php"; ?>