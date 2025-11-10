<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $motdepasse = $_POST['motdepasse'] ?? '';

    if (!empty($nom) && !empty($motdepasse)) {
        $_SESSION['utilisateur'] = $nom;
        header('Location: affichage.php');
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/login-style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Connexion à votre espace de souhaits</h2>

            <?php if (!empty($erreur)): ?>
                <p class="erreur"><?php echo $erreur; ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="nom" placeholder="Nom d'utilisateur" required>
                <input type="password" name="motdepasse" placeholder="Mot de passe" required>
                <button type="submit">Se connecter</button>
            </form>
        </div>
    </div>
</body>
</html>
