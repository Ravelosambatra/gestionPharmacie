<?php
require 'action/database.php';


function getStockInsuffisant($bdd) {
    $sql = "SELECT COUNT(*) total FROM medicament WHERE stock < 5";
    $stmt = $bdd->prepare($sql);
   // $stmt->bindParam(':seuil', $seuil, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result["total"];
    // echo "Debug: " . $result['total']; // Supprime cette ligne si tu ne veux pas de débogage
   // return (int)$result['total']; // Retourner un entier
}

?>
