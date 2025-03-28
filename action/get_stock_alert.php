<?php
require('../action/database.php');

// Définir le seuil de stock insuffisant (ex: < 5 unités)
$stock_minimum = 5;

// Récupérer les médicaments avec un stock insuffisant
$query = $bdd->prepare("SELECT Design, stock FROM medicament WHERE stock < ?");
$query->execute([$stock_minimum]);
$medicaments = $query->fetchAll(PDO::FETCH_ASSOC);

// Retourner les données sous format JSON
echo json_encode($medicaments);
?>
