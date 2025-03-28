<?php
session_start();
require("database.php");

// Vérifier si le formulaire a été soumis et que les champs sont remplis
if (isset($_POST['design']) && isset($_POST['prix']) && isset($_POST['stock'])) {
    $design = htmlspecialchars($_POST['design']);
    $prix = htmlspecialchars($_POST['prix']);
    $stock = htmlspecialchars($_POST['stock']);

    // Validation des données (prix et stock doivent être des nombres)
    if (!is_numeric($prix) || !is_numeric($stock)) {
        $_SESSION['msgError'] = "Le prix et le stock doivent être des nombres.";
        header("Location: ../page/index.php?page=medicament");
        exit();
    }

    // Vérification du Design s'il existe déjà
    $verifDesign = $bdd->prepare("SELECT * FROM medicament WHERE Design = ?");
    $verifDesign->execute(array($design));

    // Si le design n'existe pas
    if ($verifDesign->rowCount() == 0) {
        // Récupérer le dernier `numMedoc` pour générer le suivant (M1, M2, M3, ...)
        $lastMedocQuery = $bdd->query("SELECT numMedoc FROM medicament ORDER BY id_medoc DESC LIMIT 1");
        $lastMedoc = $lastMedocQuery->fetch();

        // Vérifier s'il existe déjà un médicament dans la table
        if ($lastMedoc) {
            // Extraire le numéro et incrémenter
            $lastNum = (int) substr($lastMedoc['numMedoc'], 1); // Suppression du "M" et conversion en entier
            $newNumMedoc = "M" . ($lastNum + 1);
        } else {
            // Si c'est le premier enregistrement, commencer à M1
            $newNumMedoc = "M1";
        }

        $insert = $bdd->prepare("INSERT INTO medicament(numMedoc, Design, prix_unitaire, stock) VALUES(?, ?, ?, ?)");
        $insert->execute(array($newNumMedoc, $design, $prix, $stock));



        // Enregistrer un message de succès
        $_SESSION['msgSuccess'] = "Le médicament a été ajouté avec succès.";

        // Redirection vers la page medicament
        header("Location: ../page/index.php?page=medicament");
    } else {
        // Enregistrer le message d'erreur dans la session
        $_SESSION['msgError'] = "Ce médicament existe déjà.";
        header("Location: ../page/index.php?page=medicament");
    }
} else {
    // Enregistrer le message d'erreur dans la session si les champs sont vides
    $_SESSION['msgError'] = "Tous les champs sont obligatoires.";
    header("Location: ../page/index.php?page=medicament");
}

?>
