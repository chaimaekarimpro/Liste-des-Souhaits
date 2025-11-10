<?php
require 'connexion.php';

try {
    $sql = "SELECT * FROM mes_souhaits ORDER BY id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $souhaits = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) { 
    echo "Erreur de connexion : " . $e->getMessage(); 
    die();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Souhaits</title>
    <link rel="stylesheet" href="css/style-affichage.css">
</head>
<body>
    <div class="navbar">
        <a href="ajouter.php"> Ajouter un souhait</a>
    </div>

    <h2>Liste des Souhaits </h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php foreach($souhaits as $s): ?>
        <tr>
            <td><?php echo $s->id; ?></td>
            <td><?php echo $s->title; ?></td>
            <td><?php echo $s->description; ?></td> 
            <td><?php echo $s->status; ?></td>
            <td>
                <a href="modifier.php?id=<?php echo $s->id; ?>" class="btn"> Modifier</a>
                <a href="supprimer.php?id=<?php echo $s->id; ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce souhait ?');" class="supprimer"> Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>