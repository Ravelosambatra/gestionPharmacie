<?php
session_start();
require ('database.php');
var_dump($_POST);

if(!empty($_POST['design']) && !empty($_POST['prix']) && isset($_POST['stock'])) {
    $design = htmlspecialchars($_POST['design']);
    $prix = htmlspecialchars($_POST['prix']);
    $stock = htmlspecialchars($_POST['stock']);
    $num_medicament = htmlspecialchars($_POST['num_medicament']);
    

    $modifie_medicament = $bdd->prepare("UPDATE medicament SET  Design = ?, prix_unitaire = ?, stock = ?  WHERE numMedoc = ?");
    $modifie_medicament->execute(array($design, $prix ,$stock, $num_medicament));

    // Enregistrer un message de succès
    $_SESSION['msgSuccess'] = "Le médicament a été mise à jour avec succès.";

    header ('Location: ../page/index.php?page=medicament');
}else{
    $_SESSION['msgError'] = 'veuillez competer tous les champs sur la modification';
    header ('Location: ../page/index.php?page=medicament');
}