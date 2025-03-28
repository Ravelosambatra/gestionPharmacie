// =============================== validation de champs s'il etait rempli =============================================================
document.addEventListener("DOMContentLoaded", function () {

    const inputs = document.querySelectorAll("input");

    // Validation en temps réel sur chaque champ
    inputs.forEach(input => {
        input.addEventListener("input", function () {
            console.log("Validation en temps réel pour", input);
            if (!input.value.trim()) { 
                input.classList.add("is-invalid"); 
            } else {
                input.classList.remove("is-invalid"); 
            }
        });
    });
});

// ==================================== recuperer la valeur de formulaire pour faire une modification ===================================
// modal-modifie_medicament
$(document).ready(function () {
    $(".editbnt").on("click", function () {
        $("#modal-modifie_medicament").modal("show");

        let $tr = $(this).closest("tr");
        let data = $tr.find("td").map(function () {
            return $(this).text().trim();
        }).get();

        console.log("Données récupérées :", data);

        // Vérifier si la structure des données est correcte avant l'affectation
        if (data.length >= 5) {
            $('#modal-modifie_medicament #num_medicament').val(data[1]); // N° Medicament
            $('#modal-modifie_medicament #design').val(data[2]); // Design
            $('#modal-modifie_medicament #prix').val(data[3]); // Prix Unitaire
            $('#modal-modifie_medicament #stock').val(data[4]); // Stock
            $('#modal-modifie_medicament #id_medoc').val(data[5]); // Stock
            console.log('Données affectées avec succès:', data);
        } else {
            console.error("Erreur : les données du tableau sont incorrectes. Nombre de colonnes reçu :", data.length);
        }
        
    });
});

// modal-modifie_entree_stock
$(document).ready(function(){
    $('.editbnt').on('click', function(){
        $("#modal-modifie-entree-stock").modal('show');

        let $tr = $(this).closest('tr');
        let data = $tr.find("td").map(function(){
            return $(this).text().trim();
        }).get();

        // Vérifie dans la console pour voir la structure des données
        console.log("Données complètes :", data);

        // Assure-toi que la structure est correcte avant d'assigner
        if (data.length >= 5) { 
            $('#modal-modifie-entree-stock #num_entree_stock').val(data[1]); // N° Entree Stock
            $('#modal-modifie-entree-stock #num_medicament').val(data[2]); // N° Medicament
            $('#modal-modifie-entree-stock #stock_entree').val(data[3]); // Stock Entree
            $('#modal-modifie-entree-stock #date_entree').val(data[4]); // Date Entree
        } else {
            console.error("Erreur : données insuffisantes", data);
        }
    });
});

//modal-modifie_sortie_stock
$(document).ready(function(){
    $('.editbnt').on('click', function(){
        $("#modal-modifie-achat_medicament").modal('show');

        let $tr = $(this).closest('tr');
        let data = $tr.find("td").map(function(){
            return $(this).text().trim();
        }).get();

        // Vérifie dans la console pour voir la structure des données
        console.log("Données complètes :", data);

        // Assure-toi que la structure est correcte avant d'assigner
        if (data.length >= 6) { 
            $('#modal-modifie-achat_medicament #num_achat').val(data[1]); // N° Sortie Stock
            $('#modal-modifie-achat_medicament #num_medicament').val(data[2]); // N° Medicament
            $('#modal-modifie-achat_medicament #client').val(data[3]);
            $('#modal-modifie-achat_medicament #nbr').val(data[4]); // Stock Sortie
            $('#modal-modifie-achat_medicament #date_achat').val(data[5]); // Date Sortie
        } else {
            console.error("Erreur : données insuffisantes", data);
        }
    });
});



