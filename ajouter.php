<?php
require 'connexion.php';

if (isset($_POST['ajouter'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "INSERT INTO mes_souhaits (title, description, status)
            VALUES (:title, :description, :status)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':status' => $status
    ]);

    header("Location: affichage.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Souhait</title>
    <link rel="stylesheet" href="css/style-ajouter.css">
</head>
<body>
    <form method="POST">
        <input type="text" name="title" placeholder="Titre du souhait" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <select name="status">
            <option value="pas encore acheté">Pas encore acheté</option>
            <option value="acheté">Acheté</option>
        </select>
        <button type="submit" name="ajouter">Ajouter </button>
    </form>
</body>
</html>