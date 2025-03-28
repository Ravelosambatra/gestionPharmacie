<?php
require("../action/database.php");

try {
    // Requête préparée pour récupérer la recette totale
    $recette_total = $bdd->prepare("SELECT SUM(a.nbr * m.prix_unitaire) AS total_recette 
                                    FROM achat_medicament a 
                                    JOIN medicament m ON a.numMedoc = m.numMedoc");

    // Exécuter la requête
    $recette_total->execute();

    // Récupérer et formater la recette totale
    $recette_total_fetch = $recette_total->fetch(PDO::FETCH_ASSOC);
    
    if ($recette_total_fetch && isset($recette_total_fetch['total_recette'])) {
        $total_recette = number_format($recette_total_fetch['total_recette'], 2, ',', ' ');
        echo "Recette Totale : " . $total_recette . " FCFA";
    } else {
        echo "Aucune recette trouvée.";
    }
} catch (PDOException $e) {
    // En cas d'erreur, afficher un message d'erreur
    echo "Erreur : " . $e->getMessage();
}
?>
