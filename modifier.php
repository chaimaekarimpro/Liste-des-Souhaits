<?php
require 'connexion.php';
session_start();

if (!isset($_SESSION['utilisateur'])) {
    header("Location: login.php");
    exit();
}

$souhait = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM mes_souhaits WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $souhait = $stmt->fetch(PDO::FETCH_OBJ);
}

if (isset($_POST['modifier'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    try {
        $sql = "UPDATE mes_souhaits 
                SET title = :title, description = :description, status = :status 
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':description' => $description,
            ':status' => $status
        ]);
        header("Location: affichage.php");
        exit();
    } catch (PDOException $e) {
        echo "Erreur lors de la modification : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un souhait</title>
    <link rel="stylesheet" href="css/style-modifier.css">
</head>
<body>
<?php if ($souhait): ?>
<form method="POST" class="form-style">
    <input type="hidden" name="id" value="<?php echo $souhait->id; ?>">

    <input type="text" name="title" placeholder="Titre" required value="<?php echo $souhait->title; ?>">

    <textarea name="description" placeholder="Description" required><?php echo $souhait->description; ?></textarea>

    <select name="status" required>
        <option value="En attente" <?php if ($souhait->status == 'En attente') echo 'selected'; ?>>En attente</option>
        <option value="Acheté" <?php if ($souhait->status == 'Acheté') echo 'selected'; ?>>Acheté</option>
    </select>

    <button type="submit" name="modifier"> Modifier</button>
</form>
<?php else: ?>
    <p style="text-align:center;">Souhait introuvable.</p>
<?php endif; ?>
</body>
</html>
