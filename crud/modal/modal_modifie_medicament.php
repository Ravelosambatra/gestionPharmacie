<!-- Modal Modifier Medicament -->
<div class="modal fade" id="modal-modifie_medicament" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifie_medicamentLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal-modifie_medicamentLabel">Mettre à jour le Medicament</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <!-- Message d'erreur (affiché si nécessaire) -->
            <p id="error-message" style="color: red; display: none; font-weight: bold;"></p>
                <!-- Formulaire de modification du médicament -->
                <form id="form-modifie-medicament" action="../action/modifie_medicament_action.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="num_medicament" class="form-label">N° Medicament</label>
                        <input type="text" name="num_medicament" id="num_medicament" class="form-control" value="" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="design" class="form-label">Design</label>
                        <input type="text" name="design" id="design" class="form-control" value="" required>
                    </div>

                    <div class="mb-3">
                        <label for="prix" class="form-label">Prix Unitaire</label>
                        <input type="text" name="prix" id="prix" class="form-control" value="">
                    </div>
                    
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="text" name="stock" id="stock" class="form-control" value="">
                    </div>
                    
                    <!-- <input type="text" name="id_medoc" id="id_medoc" class="form-control" value="" hidden> -->
                    <div class="mt-3 d-flex gap-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Annuler
                        </button>

                        <button type="submit" class="btn btn-outline-success" id="btn-modifier" data-bs-toggle="modal" data-bs-target="#modal_confirm_modifie_medicament" >
                            <i class="bi bi-arrow-repeat"></i> Modifier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form[action='../action/modifie_medicament_action.php']");

    if (form) {
        const inputs = form.querySelectorAll("input:not([readOnly])"); // Exclut les champs readOnly
        let initialValues = {};

        // Fonction pour enregistrer les valeurs initiales à l'ouverture du modal
        function storeInitialValues() {
            inputs.forEach(input => {
                initialValues[input.id] = input.value.trim();
            });
        }

        // Appeler storeInitialValues() quand le modal s'affiche
        const modal = document.getElementById("modal-modifie_medicament");
        modal.addEventListener("shown.bs.modal", storeInitialValues);

        // Vérifier les modifications avant soumission du formulaire
        form.addEventListener("submit", function (event) {
            let modified = false;

            inputs.forEach(input => {
                if (input.value.trim() !== initialValues[input.id]) {
                    modified = true; // Un champ a changé
                }
            });

            if (!modified) {
                event.preventDefault(); // Bloque l'envoi
                Swal.fire({
                    icon: "warning",
                    title: "Aucune modification détectée !",
                    text: "⚠️ Vous devez modifier au moins un champ avant d'enregistrer.",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#d33"
                });
            }
        });
    }
});

</script>