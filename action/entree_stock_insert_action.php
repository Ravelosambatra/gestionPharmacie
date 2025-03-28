<?php
session_start();
require("database.php");

// Vérifier si tous les champs sont remplis
if (!empty($_POST['numMedoc']) && !empty($_POST['stock_entree']) && !empty($_POST['date_entree'])) {
    
    $numMedoc = $_POST['numMedoc'];
    $stock_entree = $_POST['stock_entree'];
    $date_entree = $_POST['date_entree'];

    // Vérification si le stock est un nombre valide
    if (!filter_var($stock_entree, FILTER_VALIDATE_INT)) {
        $_SESSION['msgError'] = "Le stock doit être un nombre entier.";
        header("Location: ../page/index.php?page=medicament");
        exit();
    }

    try {
        // Récupérer le dernier `numEntree` pour générer le suivant (ES1, ES2, ...)
        $query = $bdd->query("SELECT numEntree FROM entree ORDER BY id_entree DESC LIMIT 1");
        $lastEntry = $query->fetch(PDO::FETCH_ASSOC);

        if ($lastEntry) {
            preg_match('/ES(\d+)/', $lastEntry['numEntree'], $matches);
            $newNum = isset($matches[1]) ? (int)$matches[1] + 1 : 1;
        } else {
            $newNum = 1;
        }

        $newNumEntree = "ES" . $newNum;

        // Préparation de la requête pour l'insertion
        $insert = $bdd->prepare("INSERT INTO entree (numEntree, numMedoc, stock_entree, date_entree) VALUES (:numEntree, :numMedoc, :stock_entree, :date_entree)");
        $insert->bindParam(':numEntree', $newNumEntree, PDO::PARAM_STR);
        $insert->bindParam(':numMedoc', $numMedoc, PDO::PARAM_STR);
        $insert->bindParam(':stock_entree', $stock_entree, PDO::PARAM_INT);
        $insert->bindParam(':date_entree', $date_entree, PDO::PARAM_STR);

        // Mettre à jour le stock du médicament
        $updateStock = $bdd->prepare("UPDATE medicament SET stock = stock + ? WHERE numMedoc = ?");
        $updateStock->execute([$stock_entree, $numMedoc]);

        if ($insert->execute()) {
            $_SESSION['msgSuccess'] = "L'entrée de stock a été ajoutée avec succès.";
        } else {
            $_SESSION['msgError'] = "Une erreur est survenue lors de l'ajout.";
        }

        header("Location: ../page/index.php?page=entree_stock");
        exit();

    } catch (Exception $e) {
        $_SESSION['msgError'] = "Erreur : " . $e->getMessage();
        header("Location: ../page/index.php?page=entree_stock");
        exit();
    }

} else {
    $_SESSION['msgError'] = "Tous les champs sont obligatoires.";
    header("Location: ../page/index.php?page=entree_stock");
    exit();
}

?>
