<?php
require 'connexion.php';

// Supprimer
if (isset($_POST['supprimer'])) {
    $req = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
    $req->execute([$_POST['supprimer']]);
    header('Location: index.php');
    exit;
}

// Ajouter ou modifier
$erreur = '';
if (isset($_POST['enregistrer'])) {
    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $filiere = trim($_POST['filiere']);

    if ($nom == '' || $prenom == '' || $email == '' || $filiere == '') {
        $erreur = 'Remplissez tous les champs.';
    } else {
        // Vérifier que l'email n'est pas utilisé par un autre étudiant
        $req = $pdo->prepare('SELECT id FROM etudiants WHERE email = ? AND id != ?');
        $req->execute([$email, (int) $id]);

        if ($req->fetch()) {
            $erreur = 'Cet email existe déjà.';
        } elseif ($id == '') {
            $req = $pdo->prepare('INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?, ?, ?, ?)');
            $req->execute([$nom, $prenom, $email, $filiere]);
            header('Location: index.php');
            exit;
        } else {
            $req = $pdo->prepare('UPDATE etudiants SET nom = ?, prenom = ?, email = ?, filiere = ? WHERE id = ?');
            $req->execute([$nom, $prenom, $email, $filiere, $id]);
            header('Location: index.php');
            exit;
        }
    }
}

// Étudiant à modifier
$e = ['id' => '', 'nom' => '', 'prenom' => '', 'email' => '', 'filiere' => ''];
if (isset($_GET['id'])) {
    $req = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $req->execute([$_GET['id']]);
    $trouve = $req->fetch();
    if ($trouve) {
        $e = $trouve;
    }
}

$etudiants = $pdo->query('SELECT * FROM etudiants')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Gestion des étudiants</h1>
    <p class="erreur"><?= $erreur ?></p>

    <form method="post" class="bloc">
        <input type="hidden" name="id" value="<?= $e['id'] ?>">
        <input name="nom" placeholder="Nom" value="<?= htmlspecialchars($e['nom']) ?>" required>
        <input name="prenom" placeholder="Prénom" value="<?= htmlspecialchars($e['prenom']) ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($e['email']) ?>" required>
        <input name="filiere" placeholder="Filière" value="<?= htmlspecialchars($e['filiere']) ?>" required>
        <button name="enregistrer"><?= $e['id'] ? 'Modifier' : 'Ajouter' ?></button>
    </form>

    <div class="table-scroll">
    <table>
        <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Filière</th><th>Actions</th></tr>
        <?php foreach ($etudiants as $ligne) { ?>
        <tr>
            <td><?= htmlspecialchars($ligne['nom']) ?></td>
            <td><?= htmlspecialchars($ligne['prenom']) ?></td>
            <td><?= htmlspecialchars($ligne['email']) ?></td>
            <td><?= htmlspecialchars($ligne['filiere']) ?></td>
            <td>
                <a href="index.php?id=<?= $ligne['id'] ?>">Modifier</a>
                <form method="post" style="display:inline">
                    <button class="danger" name="supprimer" value="<?= $ligne['id'] ?>">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</main>
</body>
</html>
