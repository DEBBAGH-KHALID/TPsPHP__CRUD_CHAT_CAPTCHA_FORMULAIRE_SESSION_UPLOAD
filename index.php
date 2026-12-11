<?php
session_start();

$message = '';
if (isset($_POST['code'])) {
    if (isset($_SESSION['code']) && strtoupper($_POST['code']) == $_SESSION['code']) {
        $message = '<p class="ok">Code correct.</p>';
    } else {
        $message = '<p class="erreur">Code incorrect.</p>';
    }
    unset($_SESSION['code']); // un code sert une seule fois
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>CAPTCHA</h1>
    <?= $message ?>

    <form method="post" class="bloc">
        <p><img src="image.php?<?= time() ?>" alt="captcha"></p>
        <p><a href="index.php">Nouveau code</a></p>
        <input name="code" placeholder="Recopiez le code" required>
        <button>Vérifier</button>
    </form>
</main>
</body>
</html>
