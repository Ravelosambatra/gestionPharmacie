<?php
// Connexion à la base de données
require("../action/database.php");

// Fonction pour récupérer la recette totale
function getRecetteTotale($bdd) {
    try {
        $recette_total = $bdd->prepare("SELECT SUM(a.nbr * m.prix_unitaire) AS total_recette 
                                        FROM achat_medicament a 
                                        JOIN medicament m ON a.numMedoc = m.numMedoc");
        $recette_total->execute();
        $recette_total_fetch = $recette_total->fetch(PDO::FETCH_ASSOC);

        if ($recette_total_fetch && isset($recette_total_fetch['total_recette'])) {
            // Formater la recette avec 2 décimales sans séparateur de milliers
            return number_format($recette_total_fetch['total_recette'], 2, ',', ''); // Format: 25000,00 AR
        } else {
            return '0';
        }
    } catch (PDOException $e) {
        // Gestion d'erreur en cas de problème de requête
        return 'Erreur de récupération';
    }
}

function getTotalMedicaments($bdd) {
    try {
        // Requête SQL pour compter le nombre total de médicaments
        $query = "SELECT COUNT(*) AS total_medoc FROM medicament";
        $stmt = $bdd->prepare($query);
        $stmt->execute();

        // Récupération du résultat
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_medoc'];
    } catch (PDOException $e) {
        // Gestion des erreurs
        echo "Erreur : " . $e->getMessage();
        return 0;
    }
}

function getTotalAchat($bdd) {
    try {
        // Requête SQL pour récupérer le total des achats mensuels
        $query = "
            SELECT 
                MONTH(date_achat) AS mois, 
                SUM(nbr) AS total_achat 
            FROM achat_medicament 
            GROUP BY mois 
            ORDER BY mois
        ";

        $stmt = $bdd->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Tableau des mois en français
        $mois_fr = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];

        // Tableaux séparés pour les mois et les totaux des achats
        $mois = [];
        $achats = [];

        // Convertir les mois en français et extraire les totaux des achats
        foreach ($result as $row) {
            $mois[] = $mois_fr[$row['mois']];  // Mois en français
            $achats[] = $row['total_achat'];  // Total des achats
        }

        // Retourner les résultats sous forme de tableau associatif
        return ['mois' => $mois, 'achats' => $achats];
    } catch (PDOException $e) {
        echo json_encode(["error" => $e->getMessage()]);
        return ['mois' => [], 'achats' => []];
    }
}


function getTotalEntreeStock($bdd) {
    try {
        // Requête SQL pour compter le nombre total de médicaments
        $query = "SELECT COUNT(*) AS total_entree FROM entree";
        $stmt = $bdd->prepare($query);
        $stmt->execute();

        // Récupération du résultat
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_entree'];
    } catch (PDOException $e) {
        // Gestion des erreurs
        echo "Erreur : " . $e->getMessage();
        return 0;
    }
}


function getTop5Medicaments($bdd) {
    try {
        // Requête SQL pour récupérer les 5 médicaments les plus vendus
        $query = "
            SELECT m.numMedoc, m.Design, SUM(a.nbr) AS total_vendus
            FROM achat_medicament a
            JOIN medicament m ON a.numMedoc = m.numMedoc
            GROUP BY m.numMedoc, m.Design
            ORDER BY total_vendus DESC
            LIMIT 5
        ";
        
        $stmt = $bdd->prepare($query);
        $stmt->execute();
        $top5 = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Retourner les résultats
        return $top5;
    } catch (PDOException $e) {
        // Gestion d'erreur en cas de problème de requête
        return 'Erreur de récupération des médicaments';
    }
}

// Fonction pour récupérer les médicaments en rupture de stock
function getMedsRuptureStock($bdd) {
    try {
        $query = "
            SELECT m.numMedoc, m.Design, m.stock
            FROM medicament m
            WHERE m.stock < 5
            ORDER BY m.stock ASC
        ";
        
        // Préparation et exécution de la requête
        $stmt = $bdd->prepare($query);
        $stmt->execute();

        // Récupérer les résultats
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Gestion d'erreur en cas de problème
        return [];
    }
}

function getMedsStockEgalZero($bdd) {
    try {
        // Requête SQL pour récupérer les médicaments avec un stock égal à 0
        $query = "
            SELECT m.numMedoc, m.Design, m.stock
            FROM medicament m
            WHERE m.stock = 0
            ORDER BY m.Design ASC
        ";
        
        // Préparation et exécution de la requête
        $stmt = $bdd->prepare($query);
        $stmt->execute();

        // Récupérer les résultats
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Gestion d'erreur en cas de problème
        return [];
    }
}


function getRecettesMensuelles($bdd) {
    $sql = "SELECT DATE_FORMAT(date_achat, '%m') AS mois_num, 
                   DATE_FORMAT(date_achat, '%Y-%m') AS mois_annee, 
                   SUM(nbr * prix_unitaire) AS recette
            FROM achat_medicament 
            JOIN medicament ON achat_medicament.numMedoc = medicament.numMedoc
            WHERE date_achat >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
            GROUP BY mois_annee
            ORDER BY mois_annee";

    $result = $bdd->query($sql);
    $data = [];

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        // Conversion du mois en texte français
        $date = DateTime::createFromFormat('!m', $row['mois_num']);
        $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::FULL, IntlDateFormatter::NONE);
        $formatter->setPattern('MMMM'); // Format du mois en toutes lettres
        $row['mois_nom'] = ucfirst($formatter->format($date)); // Ex: 'Mars'


        $data[] = $row;
    }

    return $data;
}


