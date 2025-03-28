<?php

try {
    $bdd = new PDO('mysql:host=localhost; dbname=gestion_pharmacie; charset=utf8', 'root', '');
    // echo "connecter";
}catch(Exception $e) {
    die('une erreur a éte trouvée : ' .$e->getMessage());
}