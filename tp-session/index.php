<?php
session_start();
require 'connexion.php';

$message = '';

// Inscription
if (isset($_POST['inscription'])) {
    $login = trim($_POST['login']);
    $mdp = $_POST['mdp'];

    $req = $pdo->prepare('SELECT id FROM utilisateurs WHERE login = ?');
    $req->execute([$login]);

    if ($login == '' || strlen($mdp) < 6) {
        $message = 'Login obligatoire et mot de passe de 6 caractères minimum.';
    } elseif ($req->fetch()) {
        $message = 'Ce login est déjà pris.';
    } else {
        $req = $pdo->prepare('INSERT INTO utilisateurs (login, mot_de_passe) VALUES (?, ?)');
        $req->execute([$login, password_hash($mdp, PASSWORD_DEFAULT)]);
        $message = 'Compte créé, connectez-vous.';
    }
}

// Connexion
if (isset($_POST['connexion'])) {
    $req = $pdo->prepare('SELECT * FROM utilisateurs WHERE login = ?');
    $req->execute([trim($_POST['login'])]);
    $user = $req->fetch();

    if ($user && password_verify($_POST['mdp'], $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = $user['login'];
        $_SESSION['visites'] = 0;
        header('Location: index.php');
        exit;
    }
    $message = 'Login ou mot de passe incorrect.';
}

// Déconnexion
if (isset($_POST['deconnexion'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Session</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Session</h1>
    <p><?= $message ?></p>

    <?php if (isset($_SESSION['login'])) { ?>
        <?php $_SESSION['visites']++; ?>
        <p>Bonjour <b><?= htmlspecialchars($_SESSION['login']) ?></b></p>
        <p>Nombre de visites : <?= $_SESSION['visites'] ?></p>
        <form method="post">
            <button name="deconnexion">Se déconnecter</button>
        </form>
    <?php } else { ?>
        <form method="post" class="bloc">
            <input name="login" placeholder="Login" maxlength="30" required>
            <input type="password" name="mdp" placeholder="Mot de passe" required>
            <button name="connexion">Se connecter</button>
            <button name="inscription">S'inscrire</button>
        </form>
    <?php } ?>
</main>
</body>
</html>
