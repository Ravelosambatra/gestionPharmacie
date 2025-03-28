<?php

require('database.php');

$affiche_entree_stock = $bdd->query('SELECT * FROM entree WHERE id_entree ORDER BY id_entree DESC');
