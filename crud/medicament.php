<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require ("../action/database.php");
require ("../include/head.php");
require ("../action/affichage_medicament.php");
require ("../crud/modal/modal_ajout_medicament.php");
require ("../crud/modal/modal_modifie_medicament.php");
require ("../action/recherche_design_action.php");
?>
 

<body>
<div class="container mt-2">
    <form class="form-search" method="GET">
        <input type="hidden" name="page" value="medicament"> <!-- Fixer la page après recherche -->
        <div class="form-group d-flex justify-content-between align-items-center mb-3">
            <div class="position-relative flex-grow-1">
                <input type="search" name="search" class="form-control form-control-lg" placeholder="Rechercher par Design..." aria-label="Rechercher le Design" id="search-input">
                <i class="bi bi-search position-absolute icon-search" onclick="document.getElementById('search-input').form.submit();"></i> <!-- Icône cliquable pour soumettre le formulaire -->
            </div>
        </div>
    </form>





   <!-- Affichage du message s'il n'y a aucun résultat -->
   <?php if (!empty($message)) : ?>
        <script>
            $(document).ready(function() {
                updateNotification(); // Appel au chargement initial de la page
            });
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: 'Erreur',
                    text: <?= json_encode($message); ?>,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    position: 'top-end',
                    toast: true,
                    timer: 5000,
                    showConfirmButton: false
                });
            });
        </script>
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
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: 'Erreur',
                    text: <?= json_encode($_SESSION['msgError']); ?>,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    position: 'top-end',
                    showConfirmButton: true,
                    timer: 3000, // L'alerte disparaît après 3 secondes
                    toast: true
                });
            });
        </script>
    <?php unset($_SESSION['msgError']); ?>
    <?php endif; ?>

    <div class="panel panel-default">
        <div class="card">
        
            <div class="card-header">
                <div class="row pt-2">
                    <h4 class="panel-title">
                        Medicament
                        <button class="btn btn-info float-end" data-bs-toggle="modal" data-bs-target="#form-ajout-medicament" style="color: white; border-radius: 3px;">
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
                                <th>N° Medicament</th>
                                <th>Design</th>
                                <th>Prix Unitaire</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while($medicament = $get_all_design->fetch()) {
                            ?>
                            <tr>
                                <td><input type="checkbox" class="rowCheckbox"></td>
                                <td><?= $medicament['numMedoc']; ?></td>
                                <td><?= $medicament['Design']; ?></td>
                                <td><?= $medicament['prix_unitaire']; ?> Ar</td>
                                <td><?= $medicament['stock']; ?></td>
                                <td hidden><?= $medicament['id_medoc']; ?></td>
                                <td>
                                    <a class="btn btn-primary m-2 editbnt" href="" data-bs-toggle="modal" data-bs-target="#modal-modifie_medicament" name="btn_modifie" style="color: white;">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a class="btn btn-danger" href="javascript:void(0);" onclick="confirmDelete(<?= $medicament['id_medoc']; ?>, '<?= htmlspecialchars($medicament['Design']); ?>')" style="color: white;">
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
function confirmDelete(id, design) {
    Swal.fire({
        title: "Confirmation",
        html: "Voulez-vous vraiment supprimer <strong>" + design + "</strong> ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Oui, supprimer",
        cancelButtonText: "Annuler"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../action/suppression_medicament_action.php?id=" + id;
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

<style>
.form-search {
    max-width: 600px; /* Limite la largeur du formulaire pour une meilleure lisibilité */
    margin: 0 auto;   /* Centre le formulaire horizontalement */
}

/* Style de l'input de recherche */
input[type="search"] {
    border: none; /* Supprime toutes les bordures */
    border-bottom: 2px solid rgba(64, 64, 64, 0.1); /* Bordure en bas seulement */
    border-radius: 0; /* Pas de coins arrondis */
    box-shadow: none; /* Pas d'ombre */
    padding: 0.375rem 0.75rem; /* Ajuste le padding pour l'input */
    transition: all 0.3s ease; /* Transition pour l'effet de focus */
    width: 100%; /* Assure que l'input prend toute la largeur disponible */
}

/* Changement d'apparence de l'input au focus */
input[type="search"]:focus {
    outline: none; /* Supprime le contour au focus */
    border-bottom-color: #28a745; /* Bordure verte au focus */
    box-shadow: none; /* Pas d'ombre au focus */
}

/* Style du bouton */
.btn-search[type="submit"] {
    border-radius: 8px; /* Coins arrondis pour le bouton */
    transition: background-color 0.3s ease; /* Transition pour le changement de couleur */
}

/* Effet de survol pour le bouton */
.btn-search[type="submit"]:hover {
    background-color: #218838; /* Change la couleur de fond au survol */
    color: white; /* Change la couleur du texte */
}

/* Espacement entre les éléments */
.form-group {
    gap: 10px; /* Espacement entre les éléments de la classe form-group */
    display: flex; /* Flexbox pour aligner les éléments */
    align-items: center; /* Aligne verticalement les éléments */
}
input[type="search"]::placeholder {
    font-size: 1rem; /* Définit la taille de police du placeholder */
    color: rgba(0, 0, 0, 0.6); /* Couleur du texte du placeholder (gris clair) */
}

/* Positionner l'icône à droite et la centrer verticalement */
.position-relative {
    position: relative;
}

.icon-search {
    cursor: pointer;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    transition: color 0.3s ease; /* Transition pour changer la couleur */
}

/* Ajouter un effet de focus pour l'input */
input[type="search"]:focus + .icon-search {
    color: #28a745; /* Changer la couleur de l'icône en vert lors du focus */
}

/* Style de l'input */
input[type="search"] {
    padding-right: 40px; /* Assurer que l'icône ne se superpose pas au texte */
}


</style>
</body>