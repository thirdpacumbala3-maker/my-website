<?php
require __DIR__ . "/includes/app.php";
require __DIR__ . "/includes/header.php";
?>
<section class="intro">
  <h1>Merienda na may balik sa suki.</h1>
  <p>Bawat bili, isang tatak. Mapuno ang <?= $kailangan ?>, libre ang isang Milk Tea.</p>
  <a class="btn" href="<?= user() ? "card.php" : "register.php" ?>">Simulan ang card mo</a>
</section>

<div class="columns">
  <section id="menu">
    <h2>Menu</h2>
    <ul class="menu">
      <?php foreach ($products as [$pangalan, $presyo]): ?>
        <li><span><?= e($pangalan) ?></span><i></i><b>&#8369;<?= e($presyo) ?></b></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="board">
    <h2>Promo ngayon</h2>
    <?php foreach ($promos as $promo): ?>
      <p><?= e($promo) ?></p>
    <?php endforeach; ?>
  </section>
</div>

<section class="how">
  <h2>Paano makakuha ng tatak</h2>
  <ol>
    <li>Gumawa ng account at ipakita ang code mo sa counter.</li>
    <li>Bumili. Lalagyan ng staff ng tatak ang card mo.</li>
    <li>Magdala ng kaibigan. Ilalagay niya ang code mo sa pag-sign up, at may tatak ka sa una niyang bili.</li>
  </ol>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>