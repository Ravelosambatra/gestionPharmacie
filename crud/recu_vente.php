
<?php
require('../include/head.php'); // Inclusion du fichier head.php
require('../action/database.php'); // Connexion à la base de données


    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id_achat = intval($_GET['id']);

        // Récupérer les détails de l'achat
        $vente = $bdd->prepare("SELECT a.*, m.Design, m.prix_unitaire 
                            FROM achat_medicament a 
                            INNER JOIN medicament m ON a.numMedoc = m.numMedoc
                            WHERE a.id_achat = ?");
        $vente->execute([$id_achat]);
        $achat = $vente->fetch();

        if (!$achat) {
            die("Achat non trouvé !");
        }
    } else {
        die("Aucun identifiant d'achat fourni !");
    }
?>


    <style>
        body { font-family: Arial, sans-serif; }
        .invoice-container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; }
        .header { text-align: center; margin-bottom: 20px; }
        .table th, .table td { text-align: left; }
        .btn-print { margin-top: 20px; }
        
        @media print {
            button {
                display: none !important;
            }
        }

    </style>

<body>

    <div class="invoice-container mt-5 pt-4">
        <div class="header">
            <h2>Facture</h2>
            <p><strong>Numéro Achat :</strong> <?= htmlspecialchars($achat['num_achat']); ?></p>
        </div>

        <table class="table table-bordered">
            <tr>
                <th>Nom du Client</th>
                <td><?= htmlspecialchars($achat['nom_client']); ?></td>
            </tr>
            <tr>
                <th>Produit</th>
                <td><?= htmlspecialchars($achat['Design']); ?></td>
            </tr>
            <tr>
                <th>Quantité</th>
                <td><?= htmlspecialchars($achat['nbr']); ?></td>
            </tr>
            <tr>
                <th>Prix Unitaire</th>
                <td><?= htmlspecialchars($achat['prix_unitaire']); ?> Ar</td>
            </tr>
            <tr>
                <th>Total</th>
                <td><strong><?= htmlspecialchars($achat['nbr'] * $achat['prix_unitaire']); ?> Ar</strong></td>
            </tr>
            <tr>
                <th>Date d'achat</th>
                <td><?= htmlspecialchars($achat['date_achat']); ?></td>
            </tr>
        </table>

        <div class="d-flex align-items-center justify-content-center" style="gap: 10px;">
            <button class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimer
            </button>
            <button class="btn btn-secondary btn-sm" onclick="window.history.back()">
                Annuler l'impression
            </button>
        </div>



        </div>
        
    </div>

</body>
