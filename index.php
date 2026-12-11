<?php
$message = '';

// Envoyer un fichier
if (isset($_POST['envoyer'])) {
    $fichier = $_FILES['fichier'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

    if ($fichier['error'] != 0) {
        $message = "Erreur pendant l'envoi.";
    } elseif (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
        $message = 'Seuls les fichiers jpg, png, gif et pdf sont acceptés.';
    } elseif ($fichier['size'] > 2000000) {
        $message = 'Fichier trop gros (2 Mo maximum).';
    } else {
        // Nouveau nom pour ne pas écraser un fichier existant
        $nom = uniqid() . '.' . $extension;
        move_uploaded_file($fichier['tmp_name'], 'fichiers/' . $nom);
        $message = 'Fichier envoyé.';
    }
}

// Supprimer un fichier
if (isset($_POST['supprimer'])) {
    $chemin = 'fichiers/' . basename($_POST['supprimer']);
    if (is_file($chemin)) {
        unlink($chemin);
    }
}

// Liste des fichiers (sans les fichiers cachés)
$fichiers = array_map('basename', glob('fichiers/*'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Upload</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Upload</h1>
    <p><?= $message ?></p>

    <form method="post" enctype="multipart/form-data" class="bloc">
        <input type="file" name="fichier" required>
        <button name="envoyer">Envoyer</button>
    </form>

    <?php foreach ($fichiers as $f) { ?>
        <form method="post">
            <a href="fichiers/<?= htmlspecialchars($f) ?>"><?= htmlspecialchars($f) ?></a>
            <button class="danger" name="supprimer" value="<?= htmlspecialchars($f) ?>">Supprimer</button>
        </form>
    <?php } ?>
</main>
</body>
</html>
