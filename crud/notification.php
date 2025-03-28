<?php 
require('../function.php');
//ruputre en stock medicament < à 5
$medicaments_rupture_stock = getMedsRuptureStock($bdd);

?>

<div class="container my-4 p-3 border rounded shadow bg-white">
    <div class="row">
        <!-- Titre centré -->
        <div class="col-12 text-center mb-3">
            <h2>
                <i class="bi bi-bell-fill text-danger"></i> Médicaments en Rupture de Stock
            </h2>
        </div>

        <!-- Liste des médicaments -->
        <div class="col-12">
            <div class="p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                <ul class="list-group">
                    <?php if (!empty($medicaments_rupture_stock)): ?>
                        <?php foreach ($medicaments_rupture_stock as $medicament): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center 
                                <?php echo ($medicament['stock'] == 0) ? 'list-group-item-danger' : 'list-group-item-warning'; ?>">
                                <strong><?php echo htmlspecialchars($medicament['Design']); ?></strong>
                                <span class="badge bg-danger rounded-pill">
                                    Stock : <?php echo $medicament['stock']; ?> unités
                                </span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted text-center">
                            <i class="bi bi-check-circle-fill text-success"></i> Aucun médicament en rupture
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>




<style>
    .list-group-item {
        transition: transform 0.3s ease;
    }

    .list-group-item:hover {
        transform: translateY(-5px) scale(1.01); /* Déplace de 5px vers le haut et agrandit l'élément de 5% */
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
        }
        .top-medocs li strong {
            color: #333;
        }
</style>