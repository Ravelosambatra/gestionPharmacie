<?php require ('../action/affichage_medicament.php'); ?>
<!-- Modal Ajout Achat Medicament -->
<div class="modal fade" id="form-ajout-achat-medicament" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="form-ajoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-ajoutLabel">Enregistrer un Achat</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-ajout-achat" method="post" action="../action/ahat_medicament_insert_action.php">
                    <div class="mb-3">
                        <label for="num_achat" class="form-label">N° Achat</label>
                        <input type="text" name="num_achat" id="num_achat" class="form-control" readonly required>
                    </div>
                    
                    <div class="mb-3">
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
                        <label for="nom_client" class="form-label">Nom du Client <span class="required">*</span></label>
                        <input type="text" name="nom_client" id="nom_client" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nbr" class="form-label">Quantité <span class="required">*</span></label>
                        <input type="number" name="nbr" id="nbr" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date_achat" class="form-label">Date d'Achat <span class="required">*</span></label>
                        <input type="date" name="date_achat" id="date_achat" class="form-control" required>
                    </div>
                    
                    <div class="mt-3 d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-outline-primary" id="submit-btn">
                            <i class="bi bi-plus-circle-dotted"></i> Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
