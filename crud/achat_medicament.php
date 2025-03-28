<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require ('../action/database.php');
require ('../include/head.php');
require ('../action/affichage_achat_medicament_action.php');
require ('modal/modal_ajout_achat_medicament.php');
require ('modal/modal_modifie_achat_medicament.php');
?>

<body>
<div class="container mt-5">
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

    <?php if (isset($_SESSION['msgError'])): ?>
        <script>
            Swal.fire({
                title: 'Erreur',
                text: '<?= $_SESSION['msgError']; ?>',
                icon: 'error',
                confirmButtonText: 'OK',
                position: 'top-end',
                showConfirmButton: true,
                timer: 3000,
                toast: true,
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
                        Achat Médicament
                        <button class="btn btn-info float-end" data-bs-toggle="modal" data-bs-target="#form-ajout-achat-medicament" style="color: white; border-radius: 3px;">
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
                                <th>N° Achat</th>
                                <th>N° Médicament</th>
                                <th>Client</th>
                                <th>Quantité</th>
                                <th>Date Achat</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                            <tbody>
                                <?php

                                    while($achat = $affiche_achat_medicament->fetch()) {
                                        ?>
                                            <tr>
                                                <td><input type="checkbox" class="rowCheckbox"></td>
                                                <td><?= $achat['num_achat']; ?></td>
                                                <td><?= $achat['numMedoc']; ?></td>
                                                <td><?= $achat['nom_client']; ?></td>
                                                <td><?= $achat['nbr']; ?></td>
                                                <td><?= $achat['date_achat']; ?></td>
                                                <td>
                                                    <a class="btn btn-warning fw-bold" href="../crud/recu_vente.php?id=<?= $achat['id_achat']; ?>"><i class="bi bi-file-earmark text-white"></i></a>

                                                    <a class="btn btn-primary m-2 editbnt" href="" data-bs-toggle="modal" data-bs-target="#modal-modifie-achat_medicament" style="color: white;">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a class="btn btn-danger" style="color: white;" 
                                                    onclick="confirmDelete(<?= $achat['id_achat']; ?>, '<?= htmlspecialchars($achat['num_achat']); ?>')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                    }
                                    ?>
                            </tbody>
                    </table>
                </div>
            </div>  
        </div>
    </div>
</div>

<script>

    // Fonction pour afficher la boîte de confirmation avant suppression
function confirmDelete(id, achat) {
    Swal.fire({
        title: "Confirmation",
        html: "Voulez-vous vraiment supprimer <strong>" + achat + "</strong> ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Oui, supprimer",
        cancelButtonText: "Annuler"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../action/suppression_achat_medicament_action.php?id=" + id;
        }
    });
}

// 
function toggleSelection() {
        let selectAllCheckbox = document.getElementById('selectAll');
        let checkboxes = document.querySelectorAll('.rowCheckbox');

        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    }
</script>

</body>
