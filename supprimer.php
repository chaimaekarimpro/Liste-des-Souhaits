<?php
require 'connexion.php';

try {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $sql = "DELETE FROM mes_souhaits WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        header("Location: affichage.php");
        exit();
    }
} catch (PDOException $e) {
    echo "Erreur lors de la suppression : " . $e->getMessage();
}
?>  