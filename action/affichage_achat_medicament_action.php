<?php
//affichage de medicament
require ("database.php");
$affiche_achat_medicament = $bdd->query("SELECT * FROM achat_medicament WHERE id_achat ORDER BY id_achat DESC");