<?php $me = user(); ?>
<!DOCTYPE html>
<html lang="fil">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tindahan) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="index.php"><?= e($tindahan) ?></a>
  <nav>
    <a href="index.php#menu">Menu</a>
    <?php if (!$me): ?>
      <a href="login.php">Log in</a>
      <a class="btn" href="register.php">Kumuha ng card</a>
    <?php else: ?>
      <a href="<?= $me["role"] === "staff" ? "admin.php" : "card.php" ?>"><?= $me["role"] === "staff" ? "Staff" : "Aking card" ?></a>
      <form method="post" action="logout.php"><?= token() ?><button class="link">Log out</button></form>
    <?php endif; ?>
  </nav>
</header>
<main>