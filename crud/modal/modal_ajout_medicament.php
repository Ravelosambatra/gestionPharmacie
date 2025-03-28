
<!-- Modal Ajout Medicament -->
<div class="modal fade" id="form-ajout-medicament" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="form-ajoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-ajoutLabel">Enregistrer un Medicament</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form id="form-ajout-medicament" method="post" action="../action/medicament_insert_action.php">
                    <div class="mb-3">
                        <label for="num_medicament" class="form-label">N° Medicament</label>
                        <input type="text" name="num_medicament" id="num_medicament" class="form-control" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="design" class="form-label">Design <span class="required">*</span></label>
                        <input type="text" name="design" id="design" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="prix" class="form-label">Prix Unitaire <span class="required">*</span></label>
                        <input type="text" name="prix" id="prix" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock <span class="required">*</span></label>
                        <input type="text" name="stock" id="stock" class="form-control" value="0" required>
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

<script>

</script>
