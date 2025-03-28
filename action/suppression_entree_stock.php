<?php
require 'database.php';
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $id_entree_stock = $_GET['id'];
    $entree_stock_exist = $bdd->prepare("SELECT *FROM entree WHERE id_entree = ? ");
    $entree_stock_exist->execute(array($id_entree_stock));

    $_SESSION['msg_confirm'] = 'Est ce que vous êtes sûr de modifier cette medicament :' . $id_entree_stock;

    if($entree_stock_exist->rowCount() > 0 ) {
        $delete_medicament = $bdd->prepare("DELETE FROM entree WHERE id_entree = ?");
        $delete_medicament->execute(array($id_entree_stock));
        header ('Location: ../page/index.php?page=entree_stock');
        exit();
    }else{
        echo "Auccun id a été trouvé";
    }

}
else{
    echo "Auccun id a été trouvé";
}