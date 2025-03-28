<?php
require('../include/head.php');
require ('../action/affichage_medicament.php');
?>
<!-- Modal Modification entree_stock -->
<div class="modal fade" id="modal-modifie-entree-stock" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"    aria-labelledby="form-modifLabel" iner="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-modifLabel">Modification du Stock</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="form-modifie-entree-stock" method="post" action="../action/entree_stock_modifie_action.php">
                    <div class="mb-3">
                        <label for="num_entree_stock" class="form-label">N° Entrée Stock</label>
                        <input type="text" name="num_entree_stock" id="num_entree_stock" class="form-control" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="numMedoc" class="form-label">Sélectionnez le numéro du médicament :</label>
                        <select class="form-control" name="numMedoc" id="num_medicament" required>
                            <option value="" disabled selected>Choisir un médicament</option>
                            <?php while ($medicament = $affiche_medicament->fetch()) { ?>
                                <option value="<?= htmlspecialchars($medicament['numMedoc']) ?>">
                                    <?= htmlspecialchars($medicament['numMedoc']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="stock_entree" class="form-label">Stock Entrée<span class="required">*</span></label>
                        <input type="number" name="stock_entree" id="stock_entree" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="date_entree" class="form-label">Date<span class="required">*</span></label>
                        <input type="date" name="date_entree" id="date_entree" class="form-control" required>
                    </div>

                    <div class="mt-3 d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Annuler
                        </button>

                        <button type="submit" class="btn btn-outline-success">
                            <i class="bi bi-arrow-repeat"></i> Modifier
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>

$('#form-modifie-entree-stock').on('submit', function (event) {
    let initialValues = {};
    let modified = false;

    let currentValues = {
        num_medicament: $('#num_medicament').val().trim(),
        stock_entree: $('#stock_entree').val().trim(),
        date_entree: $('#date_entree').val().trim()
    };

    if (currentValues.num_medicament !== initialValues.num_medicament ||
        currentValues.stock_entree !== initialValues.stock_entree ||
        currentValues.date_entree !== initialValues.date_entree) {
        modified = true;
    }

    if (!modified) {
        event.preventDefault(); // Bloquer l'envoi du formulaire
        Swal.fire({
            icon: "warning",
            title: "Aucune modification détectée !",
            text: "Vous devez modifier au moins un champ avant d'enregistrer.",
            confirmButtonText: "OK",
            confirmButtonColor: "#d33"
        });
    }
});


</script>
