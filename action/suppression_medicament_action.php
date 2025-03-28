<?php
require 'database.php';
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $id_medicament = $_GET['id'];
    $medicament_exist = $bdd->prepare("SELECT *FROM medicament WHERE id_medoc = ? ");
    $medicament_exist->execute(array($id_medicament));

    $_SESSION['msg_confirm'] = 'Est ce que vous êtes sûr de modifier cette medicament :' . $design;

    if($medicament_exist->rowCount() > 0 ) {
        $delete_medicament = $bdd->prepare("DELETE FROM medicament WHERE id_medoc = ?");
        $delete_medicament->execute(array($id_medicament));
        header ('Location: ../page/index.php?page=medicament');
    }else{
        echo "Auccun id a été trouvé";
    }

}
// else{
//     echo "Auccun id a été trouvé";
// }
