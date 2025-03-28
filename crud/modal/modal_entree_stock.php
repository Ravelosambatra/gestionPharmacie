<?php
    require ('../action/affichage_medicament.php');
    // Récupérer la liste des entrées stock
    $entrees = $bdd->query("SELECT e.id_entree, m.Design AS nom FROM entree e INNER JOIN medicament m ON e.numMedoc = m.numMedoc");

?>
<!-- Modal Ajout entree_stock -->
<div class="modal fade" id="form-ajout-entree_stock" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="form-ajoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-ajoutLabel">Enregistrement de Stock</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="form-ajout-medicament" method="post" action="../action/entree_stock_insert_action.php">
                    <div class="mb-3">
                        <label for="num_entree_stock" class="form-label">N° Entrée Stock</label>
                        <input type="text" name="num_entree_stock" id="num_entree_stock" class="form-control" readonly required>
                    </div>

                    <div class="mb-3">
                        <?php
                        $affiche_medicament = $bdd->query("SELECT * FROM medicament");
                        ?>
                        <label for="numMedoc" class="form-label">Sélectionnez le numéro du médicament :</label>
                        <select class="form-control" name="numMedoc" id="numMedoc" required>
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

                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle-dotted"></i> Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
// Fonction de confirmation avant suppression
function confirmDelete(id, numEntree) {
    Swal.fire({
        title: "Confirmation",
        html: "Voulez-vous vraiment supprimer l'entrée <strong>" + numEntree + "</strong> ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Oui, supprimer",
        cancelButtonText: "Annuler"
    }).then((result) => {
        if (result.isConfirmed) {
            // Si confirmé, redirige vers la page de suppression
            window.location.href = "../action/suppression_entree_stock.php?id=" + id;
        }
    });
}
</script>
