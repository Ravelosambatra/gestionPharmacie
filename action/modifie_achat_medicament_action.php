<?php
session_start();
require('database.php');

if (!empty($_POST['num_achat']) && !empty($_POST['client']) && !empty($_POST['numMedoc']) && !empty($_POST['nbr']) && !empty($_POST['date_achat'])) {
    $num_achat = htmlspecialchars($_POST['num_achat']);
    $numMedoc = htmlspecialchars($_POST['numMedoc']);
    $client = htmlspecialchars($_POST['client']);
    $nbr = htmlspecialchars($_POST['nbr']);
    $date_achat = htmlspecialchars($_POST['date_achat']);

    // Vérifier si la quantité achetée est un nombre
    if (!is_numeric($nbr)) {
        $_SESSION['msgError'] = "La quantité achetée doit être un nombre.";
        header("Location: ../page/index.php?page=achat_medicament");
        exit();
    }

    // Requête de modification de l'achat
    $modifie_achat_medicament = $bdd->prepare("UPDATE achat_medicament SET numMedoc = ?, nom_client = ?, nbr = ?, date_achat = ? WHERE num_achat = ?");
    $modifie_achat_medicament->execute(array($numMedoc, $client, $nbr, $date_achat, $num_achat));

    // Sélectionner le stock actuel du médicament avant la modification
    $selectStock = $bdd->prepare("SELECT stock FROM medicament WHERE numMedoc = ?");
    $selectStock->execute([$numMedoc]);
    $stock = $selectStock->fetchColumn();  // Récupérer le stock actuel du médicament

    // Calculer la nouvelle valeur du stock après la modification
    // On soustrait le nombre précédent (ancien nbr) et on ajoute le nouveau nombre (nouveau nbr)
    $nouveauStock = $stock - $nbr;

    // Mettre à jour le stock du médicament avec la nouvelle quantité
    $updateStock = $bdd->prepare("UPDATE medicament SET stock = ? WHERE numMedoc = ?");
    $updateStock->execute([$nouveauStock, $numMedoc]);

    // Enregistrer un message de succès
    $_SESSION['msgSuccess'] = "L'achat a été modifié avec succès.";

    // Redirection vers la page de gestion des achats
    header("Location: ../page/index.php?page=achat_medicament");
    exit();
} else {
    $_SESSION['msgError'] = "Veuillez remplir tous les champs.";
    header("Location: ../page/index.php?page=achat_medicament");
    exit();
}
