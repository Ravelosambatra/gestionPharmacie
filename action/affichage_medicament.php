<?php
//affichage de medicament
require ("database.php");
$affiche_medicament = $bdd->query("SELECT * FROM medicament WHERE id_medoc ORDER BY id_medoc DESC");