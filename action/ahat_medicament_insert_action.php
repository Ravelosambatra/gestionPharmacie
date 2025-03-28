<?php
session_start();
// Inclure la connexion à la base de données
require("database.php");

// Vérifier si le formulaire a été soumis et que les champs sont remplis
if (isset($_POST['numMedoc']) && isset($_POST['nom_client']) && isset($_POST['nbr']) && isset($_POST['date_achat'])) {
    $numMedoc = htmlspecialchars($_POST['numMedoc']);
    $nom_client = htmlspecialchars($_POST['nom_client']);
    $nbr = htmlspecialchars($_POST['nbr']);
    $date_achat = htmlspecialchars($_POST['date_achat']);

    // Validation des données (nbr doit être un nombre positif)
    if (!is_numeric($nbr) || $nbr <= 0) {
        $_SESSION['msgError'] = "La quantité doit être un nombre positif.";
        header("Location: ../page/page/index.php?page=achat_medicament");
        exit();
    }

    // Vérifier si le médicament existe
    $verifMedoc = $bdd->prepare("SELECT stock FROM medicament WHERE numMedoc = ?");
    $verifMedoc->execute(array($numMedoc));
    $medicament = $verifMedoc->fetch();

    if ($medicament) {
        // Vérification du stock disponible
        if ($medicament['stock'] < $nbr) {
            $_SESSION['msgError'] = "Stock insuffisant pour cet achat.";
            header("Location: ../page/index.php?page=achat_medicament");
            exit();
        }

        // Générer le prochain numéro d'achat (A1, A2, ...)
        $lastAchatQuery = $bdd->query("SELECT num_achat FROM achat_medicament ORDER BY id_achat DESC LIMIT 1");
        $lastAchat = $lastAchatQuery->fetch();

        $newNumAchat = $lastAchat ? "A" . ((int) substr($lastAchat['num_achat'], 1) + 1) : "A1";

        // Insérer l'achat dans la base de données
        $insert_achat = $bdd->prepare("INSERT INTO achat_medicament (num_achat, numMedoc, nom_client, nbr, date_achat) VALUES(?, ?, ?, ?, ?)");
        $insert_achat->execute(array($newNumAchat, $numMedoc, $nom_client, $nbr, $date_achat));

        // Mettre à jour le stock du médicament
        $updateStock = $bdd->prepare("UPDATE medicament SET stock = stock - ? WHERE numMedoc = ?");
        $updateStock->execute([$nbr, $numMedoc]);

        // Message de succès
        $_SESSION['msgSuccess'] = "L'achat a été enregistré avec succès.";
        header("Location: ../page/index.php?page=achat_medicament");
    } else {
        $_SESSION['msgError'] = "Le médicament sélectionné n'existe pas.";
        header("Location: ../page/index.php?page=achat_medicament");
    }
} else {
    $_SESSION['msgError'] = "Tous les champs sont obligatoires.";
    header("Location: ../page/index.php?page=achat_medicament");
}

?>
