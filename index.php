<?php
session_start();
require 'connexion.php';

// Choisir un pseudo
if (isset($_POST['pseudo']) && trim($_POST['pseudo']) != '') {
    $_SESSION['pseudo'] = trim($_POST['pseudo']);
    header('Location: index.php');
    exit;
}

// Changer de pseudo
if (isset($_POST['quitter'])) {
    unset($_SESSION['pseudo']);
    header('Location: index.php');
    exit;
}

// Envoyer un message
if (isset($_SESSION['pseudo']) && isset($_POST['message']) && trim($_POST['message']) != '') {
    $req = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (?, ?)');
    $req->execute([$_SESSION['pseudo'], trim($_POST['message'])]);
    header('Location: index.php');
    exit;
}

// Les 20 derniers messages, du plus ancien au plus récent
$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC LIMIT 20')->fetchAll();
$messages = array_reverse($messages);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>CHAT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>CHAT</h1>
    <div id="messages">
    <?php foreach ($messages as $m) { ?>
        <p>
            <small>[<?= date('d/m H:i', strtotime($m['cree_le'])) ?>]</small>
            <b><?= htmlspecialchars($m['pseudo']) ?> :</b>
            <?= htmlspecialchars($m['contenu']) ?>
        </p>
    <?php } ?>
    </div>

    <p><a href="index.php">Actualiser</a></p>

    <?php if (!isset($_SESSION['pseudo'])) { ?>
        <form method="post" class="bloc">
            <input name="pseudo" placeholder="Votre pseudo" maxlength="30" required>
            <button>Entrer</button>
        </form>
    <?php } else { ?>
        <form method="post" class="bloc">
            <b><?= htmlspecialchars($_SESSION['pseudo']) ?> :</b>
            <input name="message" placeholder="Votre message" maxlength="500" required autofocus>
            <button>Envoyer</button>
        </form>
        <form method="post">
            <button name="quitter">Changer de pseudo</button>
        </form>
    <?php } ?>
</main>
</body>
</html>
