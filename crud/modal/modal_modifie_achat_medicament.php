<?php require ('../action/affichage_medicament.php'); ?>

<!-- Modal Modification achat_medicament -->
<div class="modal fade" id="modal-modifie-achat_medicament" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="form-modificationLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-modificationLabel">Modification de l'achat</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="form-modifier-achat_medicament" method="post" action="../action/modifie_achat_medicament_action.php">
                    <div class="mb-3">
                        <label for="num_achat" class="form-label">Numéro d'achat</label>
                        <input type="text" name="num_achat" id="num_achat" class="form-control" readonly required>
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
                        <label for="client" class="form-label">Client<span class="required">*</span></label>
                        <input type="text" name="client" id="client" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="nbr" class="form-label">Quantité achetée<span class="required">*</span></label>
                        <input type="number" name="nbr" id="nbr" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="date_achat" class="form-label">Date de l'achat<span class="required">*</span></label>
                        <input type="date" name="date_achat" id="date_achat" class="form-control" required>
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
