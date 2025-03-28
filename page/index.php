<?php
ob_start();
session_start();



// Inclusions des fichiers
require_once('../action/database.php');
require_once('../get_stock_notification.php');

// Définir la page par défaut et valider l'entrée
$valid_pages = ['dashboard', 'medicament', 'achat_medicament', 'entree_stock', 'notification'];
$page = isset($_GET['page']) && in_array($_GET['page'], $valid_pages) ? $_GET['page'] : 'dashboard';

// Récupérer les notifications de stock insuffisant
$stockInsuffisant = getStockInsuffisant($bdd);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Pharmacie</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap-5.0.2-dist/css/bootstrap.css">
    <link rel="stylesheet" href="../bootstrap/icon/bootstrap-icons-1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
    <script src="../bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js"></script>
    <script src="../js/script.js" defer></script>
    <script src="../js/jquery-3.6.0.min.js"></script>
    <script src="../js/jquery-3.3.1.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <!-- Sidebar -->
            <div class="sidebar bg-dark rounded col-auto col-md-4 col-lg-3 d-flex flex-column justify-content-between px-3 pt-4 w-auto ms-4 py-5 mt-3" style="height: 95vh;">
                <div class="bg-dark p-2 rounded mb-4">
                    <a class="nav-item d-flex text-decoration-none align-items-center text-white mt-1">
                        <i class="bi bi-thermometer fs-2"></i>
                        <span class="fs-4 ms-3 d-none d-sm-inline">Pharmacie</span>
                    </a>
                </div>

                <!-- Menu de navigation -->
                <ul class="nav nav-pills flex-column mt-5">
                    <?php 
                    $pages = [
                        'dashboard' => 'bi-bar-chart-line',
                        'medicament' => 'bi-box',
                        'entree_stock' => 'bi-box-seam',
                        'achat_medicament' => 'bi-capsule-pill',
                        'notification' => 'bi-bell'
                    ];
                    foreach ($pages as $page_name => $icon): ?>
                        <li class="py-3 mb-3 py-sm-0">
                            <a href="index.php?page=<?= $page_name ?>" 
                            class="nav-link text-white d-flex align-items-center position-relative <?= $page == $page_name ? 'active' : '' ?>">
                                
                                <i class="bi <?= $icon ?>"></i>
                                <span class="ms-2 d-none d-sm-inline"><?= ucfirst($page_name) ?></span>

                                <!-- Affichage du badge uniquement pour la notification -->
                                <?php if ($page_name === 'notification' && intval($stockInsuffisant) > 0): ?>
                                    <span id="badgeNotif" class="badge bg-danger position-absolute top-50 end-0 translate-middle-y"><?= intval($stockInsuffisant) ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Log out button placed in the footer of the sidebar -->
                <div class="mt-auto pb-4">
                    <i class="bi bi-box-arrow-right text-white"></i>
                    <button class="ms-2 ms-3 d-none d-sm-inline btn btn-danger" onclick="fermerOnglet()">Déconnexion</button>
                </div>
            </div>

            <!-- Main content area -->
            <div class="col container mt-3" id="content">
                <div class="col container">
                    <?php
                    // Charger le contenu en fonction de la page sélectionnée
                    $page_file = "../crud/{$page}.php";
                    if (file_exists($page_file)) {
                        include($page_file);
                    } else {
                        echo "Page non trouvée";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

<style>

body, html {
 margin: 0;
padding: 0;
height: 100%;
overflow-x: hidden;
}

/* Fixe la sidebar pour éviter tout padding dynamique après un refresh */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 300px; /* Largeur fixe */
    height: 100%;
    padding: 0; /* Aucun padding supplémentaire */
}
/* Ajustement du contenu pour qu'il ne bouge pas */
#content {
    margin-left: 300px; /* Garder un écart entre le contenu et la sidebar */
    padding: 20px;
    min-height: 100%; /* Garantir que le contenu occupe toute la hauteur */
}

/* Style des liens du menu */
.nav-link {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 10px;
    text-decoration: none;
    color: white;
    transition: background-color 0.3s, color 0.3s;
    border-radius: 5px;
}

/* Couleur de l'élément actif */
.nav-link.active {
    background-color: white !important;
    color: black !important;
}

/* Effet hover */
.nav-pills .nav-link:hover {
    background-color: white !important;
    color: black !important;
}

/* Correction du badge */
#badgeNotif {
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 50%;
    text-align: center;
}

    </style>

</body>
</html>


<?php ob_end_flush(); ?>
