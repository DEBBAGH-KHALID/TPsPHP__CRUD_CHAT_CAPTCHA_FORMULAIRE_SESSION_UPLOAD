<?php
$erreurs = [];
$nom = $email = $age = $filiere = '';

if (isset($_POST['envoyer'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $age = trim($_POST['age']);
    $filiere = $_POST['filiere'];

    if ($nom == '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Email invalide.';
    }
    if (!is_numeric($age) || $age < 16 || $age > 99) {
        $erreurs[] = "L'âge doit être entre 16 et 99.";
    }
    if ($filiere == '') {
        $erreurs[] = 'Choisissez une filière.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Formulaire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Formulaire</h1>
    <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php } ?>

    <?php if (isset($_POST['envoyer']) && count($erreurs) == 0) { ?>
        <p class="ok">Formulaire envoyé.</p>
        <p>Nom : <?= htmlspecialchars($nom) ?></p>
        <p>Email : <?= htmlspecialchars($email) ?></p>
        <p>Âge : <?= htmlspecialchars($age) ?></p>
        <p>Filière : <?= htmlspecialchars($filiere) ?></p>
    <?php } ?>

    <form method="post" novalidate class="bloc">
        <p>Nom : <input name="nom" value="<?= htmlspecialchars($nom) ?>"></p>
        <p>Email : <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"></p>
        <p>Âge : <input type="number" name="age" value="<?= htmlspecialchars($age) ?>"></p>
        <p>Filière :
            <select name="filiere">
                <option value="">-- choisir --</option>
                <?php foreach (['Informatique', 'Réseaux', 'Industriel'] as $f) { ?>
                    <option <?= $f == $filiere ? 'selected' : '' ?>><?= $f ?></option>
                <?php } ?>
            </select>
        </p>
        <button name="envoyer">Envoyer</button>
    </form>
</main>
</body>
</html>
