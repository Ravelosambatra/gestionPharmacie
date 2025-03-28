<?php
require('../function.php');
//total des medicament
$total_medoc = getTotalMedicaments($bdd);
//total entree_stock
$total_entree = getTotalEntreeStock($bdd);
// Appeler la fonction pour obtenir la recette totale
$total_recette = getRecetteTotale($bdd);
// Appel de la fonction pour récupérer les 5 médicaments les plus vendus
$medicaments =  getTop5Medicaments($bdd);
    //ruputre en stock medicament < à 5
$medicaments_rupture_stock = getMedsRuptureStock($bdd);
// Appel de la fonction pour vérifier les médicaments avec stock égal à 0
$medicaments_stock_zero = getMedsStockEgalZero($bdd);
$nombre_alertes = count($medicaments_stock_zero);
//toalAchat
$total_achat = getTotalAchat($bdd);

// Extraction des données retournées
$mois = $total_achat['mois'];   // Mois en français
$achats = $total_achat['achats']; // Totaux des achats
$valeurs = $achats;
//recette mensuelle de dernier 5 mois
$recettes = getRecettesMensuelles($bdd);

$mois = [];
$valeurs = [];

foreach ($recettes as $recette) {
    $mois[] = $recette['mois_nom']; // Stocke le nom du mois en français
    $valeurs[] = $recette['recette']; // Stocke la valeur des recettes
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    
    <!-- Lien vers Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Lien vers Font Awesome (pour les icônes) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Lien vers Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../bootstrap/sweetAlert/sweetalert2.all.min.js"></script>
    <script src="../js/jquery-3.6.0.min.js"></script>
    <script src="../js/jquery-3.3.1.js"></script>
    <script src="../js/Chart.min.js"></script>

    <style>
        .card-card {
            margin-top: 20px;
            padding: 20px 8px;
            margin-bottom: 5rem;
            box-shadow: rgba(17, 17, 26, 0.1) 0px 8px 24px, rgba(17, 17, 26, 0.1) 0px 16px 56px, rgba(17, 17, 26, 0.1) 0px 24px 80px;
            border-radius: 8px;
            transition : .3s;
        }
        .card-card:hover{
            transform: translateY(-10px);
        }
        .card-body {
            text-align: center;
        }
        .chart-container {
            height: 350px;
        }
        
        
        .medocs-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        h2{
            color: #444;
            margin-bottom: 20px;
            font-size: 1.5em;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 10px 15px;
            border-radius: 8px;
            background-color: #f5f5f5;
            display: block;
            width: fit-content;
            text-align: center;
        }
        .top-medocs {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%;
            max-width: 400px;
        }
        .list-group-item {
            background: #f5f5f5;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition : .3s;
        }
        .list-group-item:hover {
            transform: translateY(-10px);
        }
        .top-medocs li strong {
            color: #333;
        }
    </style>
</head>
<body>

    <!-- Container principal -->
    <div class="container-fluid mt-5">

        <!-- Row pour les cartes principales -->
        <div class="row justify-content-center" style="gap: 3.5rem;">
            <div class="col-lg-3 col-md-6 card-card" >
                <div>
                    <div class="card-body">
                    <h3>
                        <i class="bi bi-capsule text-success"></i>
                        <?php echo $total_medoc; ?>
                    </h3>
                    <p class="fw-bold">Total des médicaments</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 card-card">
                <div>
                    <div class="card-body">
                        <h3>
                            <i class="fas fa-capsules text-warning"></i>
                            <?php echo $total_entree; ?>
                        </h3>
                        <p class="fw-bold">Médicaments en stock</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 card-card">
                <div>
                    <div class="card-body">
                        <h3><i class="bi bi-wallet2 text-primary"> </i><?php echo $total_recette; ?> Ar</h3>
                        <p class="fw-bold">Recette totale</p>
                    </div>
                </div>
            </div>
            <?php if ($nombre_alertes > 0): ?>
            <script>
                Swal.fire({
                    title: 'Médicaments insuffisants',
                    html: `
                        <ul class="list-group list-group-flush">
                            <?php foreach ($medicaments_stock_zero as $medicament): ?>
                                <li class="list-group-item">
                                    <strong><?php echo htmlspecialchars($medicament['Design']); ?></strong>
                                    - Stock actuel : <?php echo $medicament['stock']; ?> unité(s)
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    `,
                    icon: 'warning',
                    confirmButtonText: 'Ok',
                    customClass: {
                        popup: 'swal-wide',
                        content: 'text-left'
                    }
                });
            </script>
            <?php endif; ?>
        </div>

        <!-- Row pour les graphiques -->
        <div class="row mb-5">
            <div class="col-lg-6 col-md-12">
                <div class="card-header shadow-lg bg-white py-2 px-4 rounded mb-4">Ventes mensuelles</div>
                <div class="card">
                    <div class="card-body" style="border: 2px solid transparent;">
                        <canvas id="salesBarChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card-header shadow-lg bg-white py-2 px-4 rounded mb-4">Achats par mois</div>
                <div class="card"> 
                    <div class="card-body">
                        <canvas id="purchaseLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="container">
        <div class="row">
            <div class="col md-6">
                <h2>Top 5 Médicaments les Plus Vendus</h2>
                <ul class="top-medocs list-group">
                    <?php foreach ($medicaments as $medicament): ?>
                        <li class="list-group-item">
                            <strong><?php echo htmlspecialchars($medicament['Design']); ?></strong>
                            - Vendu(e)s : <?php echo $medicament['total_vendus']; ?> unités
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <h2>Médicaments en Rupture de Stock</h2>
                <ul class="list-group top-medocs">
                    <?php if (!empty($medicaments_rupture_stock)): ?>
                        <?php foreach ($medicaments_rupture_stock as $medicament): ?>
                            <li class="list-group-item ">
                                <strong><?php echo htmlspecialchars($medicament['Design']); ?></strong>
                                - Stock actuel : <?php echo $medicament['stock']; ?> unités restantes
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item">Aucun médicament en rupture de stock.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
        
    <script>
        var ctxSalesBar = document.getElementById('salesBarChart').getContext('2d');
        var salesBarChart = new Chart(ctxSalesBar, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($mois); ?>,
                datasets: [{
                    label: 'Recettes (en Ar)',
                    data: <?php echo json_encode($valeurs); ?>,
                    fill: true,
                    backgroundColor : 'rgba(14, 234, 25, 0.44)',
                    borderColor: '#333',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        suggestedMax: 100
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 13
                            }
                        }
                    }
                }
            }
        });

    
    // Données récupérées depuis PHP
    var mois = <?php echo json_encode($mois); ?>;
    var achats = <?php echo json_encode($achats); ?>;

    // Création du graphique avec Chart.js
    var ctxPurchaseLine = document.getElementById('purchaseLineChart').getContext('2d');
    var purchaseLineChart = new Chart(ctxPurchaseLine, {
        type: 'line',
        data: {
            labels: mois,  // Mois de l'année
            datasets: [{
                label: 'Total Achat par Mois',
                data: achats,  // Totaux des achats
                fill: true,
                borderColor: 'rgb(47, 48, 48)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    suggestedMax: 100
                },
                x: {
                    ticks: {
                        font: {
                            size: 13
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
