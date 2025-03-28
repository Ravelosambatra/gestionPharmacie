<?php
require 'database.php';
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $id_achat = $_GET['id'];
    $achat_exist = $bdd->prepare("SELECT *FROM achat_medicament WHERE id_achat = ? ");
    $achat_exist->execute(array($id_achat));


    if($achat_exist->rowCount() > 0 ) {
        $delete_achat = $bdd->prepare("DELETE FROM achat_medicament WHERE id_achat = ?");
        $delete_achat->execute(array($id_achat));
        header ('Location: ../page/index.php?page=achat_medicament');
        exit();
    }else{
        echo "Auccun id a été trouvé";
    }

}
else{
    echo "Auccun id a été trouvé";
}