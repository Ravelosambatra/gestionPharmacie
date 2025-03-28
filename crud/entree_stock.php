<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require ('../action/database.php');
require ('../include/head.php');
require ('../action/affichage_entree_stock_action.php');
require ('modal/modal_entree_stock.php');
require ('modal/modal_modifie_entree_stock.php');
?>

<body>
<div class="container mt-5">
    <!-- Affichage du message s'il n'y a aucun résultat -->
    <?php if (!empty($message)) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Erreur :</strong> <?= $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['msgSuccess'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: 'Succès',
                    text: <?= json_encode($_SESSION['msgSuccess']); ?>, 
                    icon: 'success',
                    confirmButtonText: 'OK',
                    position: 'top-end',
                    toast: true,
                    timer: 3000,
                    showConfirmButton: false
                });
            });
        </script>
        <?php unset($_SESSION['msgSuccess']); ?>
    <?php endif; ?>

    <!-- Message d'erreur si défini -->
    <?php if (isset($_SESSION['msgError'])): ?>
        <script>
            Swal.fire({
                title: 'Erreur',
                text: '<?= $_SESSION['msgError']; ?>',
                icon: 'error',
                confirmButtonText: 'OK',
                position: 'top-end',  // Positionner dans le coin supérieur droit
                showConfirmButton: true, // Afficher le bouton de confirmation
                timer: 3000, // Optionnel: afficher pendant 3 secondes
                toast: true, // Affiche sous forme de toast
                didOpen: () => {
                    Swal.showLoading();
                },
                willClose: () => {
                    Swal.close();
                }
            });
        </script>
        <?php unset($_SESSION['msgError']); ?>
    <?php endif; ?>

    <div class="panel panel-default">
        <div class="card">
            <div class="card-header">
                <div class="row pt-2">
                    <h4 class="panel-title">
                        Entree Stock
                        <button class="btn btn-info float-end" data-bs-toggle="modal" data-bs-target="#form-ajout-entree_stock" style="color: white; border-radius: 3px;">
                            <i class="bi bi-plus-circle"></i> Ajouter
                        </button>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                    <table class="table table-bordered table-hover table-striped table-light">
                        <thead style="position: sticky; top: 0; z-index: 1020;">
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" onclick="toggleSelection()">
                                </th>
                                <th>N° Entree Stock</th>
                                <th>N° Medicament</th>
                                <th>Stock Entree</th>
                                <th>Date Entree</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($entree_stock = $affiche_entree_stock->fetch()) { ?>
                            <tr>
                                <td><input type="checkbox" class="rowCheckbox"></td>
                                <td><?= $entree_stock['numEntree']; ?></td>
                                <td><?= $entree_stock['numMedoc']; ?></td>
                                <td><?= $entree_stock['stock_entree']; ?></td>
                                <td><?= $entree_stock['date_entree']; ?></td>
                                <td>
                                    <a class="btn btn-primary m-2 editbnt" href="" data-bs-toggle="modal" data-bs-target="#modal-modifie-entree-stock" style="color: white;">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a class="btn btn-danger" style="color: white;" 
                                       onclick="confirmDelete(<?= $entree_stock['id_entree']; ?>, '<?= htmlspecialchars($entree_stock['numEntree']); ?>')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>  
        </div>
    </div>
</div>

<script>
    function toggleSelection() {
        let selectAllCheckbox = document.getElementById('selectAll');
        let checkboxes = document.querySelectorAll('.rowCheckbox');

        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    }
</script>
</div>
</body>