<?php
require ('database.php');

// Récupérer les designs par défaut (sans recherche)
$get_all_design = $bdd->query('SELECT * FROM medicament ORDER BY id_medoc DESC');

// Initialiser la variable de message
$message = "";

// Vérifier si une recherche a été effectuée
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $id_search = $_GET['search'];

    // Rechercher les médicaments correspondants
    $get_all_design = $bdd->prepare('SELECT * FROM medicament WHERE Design LIKE ? ORDER BY id_medoc DESC');
    $get_all_design->execute(["%$id_search%"]);

    // Vérifier si aucun résultat n'est trouvé
    if ($get_all_design->rowCount() == 0) {
        $message = "Aucun médicament trouvé pour '$id_search'";
    }
}
?>
