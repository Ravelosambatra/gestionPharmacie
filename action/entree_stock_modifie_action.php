<?php
session_start();
require('database.php');

if(!empty($_POST['num_entree_stock']) && !empty($_POST['numMedoc']) && !empty($_POST['stock_entree']) && !empty($_POST['date_entree'])) {
    $num_entree_stock = htmlspecialchars($_POST['num_entree_stock']);
    $numMedoc = htmlspecialchars($_POST['numMedoc']);
    $stock_entree = htmlspecialchars($_POST['stock_entree']);
    $date_entree = htmlspecialchars($_POST['date_entree']);

    // Vérifier si le stock entrée est un nombre
    if (!is_numeric($stock_entree)) {
        $_SESSION['msgError'] = "Le stock entrée doit être un nombre.";
        header("Location: ../page/index.php?page=entree_stock");
        exit();
    }

    // Requête de modification
    $modifie_entree_stock = $bdd->prepare("UPDATE entree SET numMedoc = ?, stock_entree = ?, date_entree = ? WHERE numEntree = ?");
    $modifie_entree_stock->execute(array($numMedoc, $stock_entree, $date_entree, $num_entree_stock));

     // Mettre à jour le stock du médicament
     $updateStock = $bdd->prepare("UPDATE medicament SET stock = ? WHERE numMedoc = ?");
     $updateStock->execute([$stock_entree, $numMedoc]);

    // Enregistrer un message de succès
    $_SESSION['msgSuccess'] = "L'entrée stock a été modifiée avec succès.";

    // Redirection vers la page entree_stock
    header("Location: ../page/index.php?page=entree_stock");
    exit();
} else {
    $_SESSION['msgError'] = "Veuillez remplir tous les champs.";
    header("Location: ../page/index.php?page=entree_stock");
    exit();
}