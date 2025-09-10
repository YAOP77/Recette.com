<?php
require_once __DIR__.'/base_connect/base.php';
require_once __DIR__.'/base_connect/commande.php';

$id= $_GET['id'];

if(isset($id) && is_numeric($id)){
    $suppresion= suppression ($id);
    header("location: recettes.php");
}

function voir_id(){
    if(require(__DIR__.'/base_connect/base.php')){
        $publications= $pdo->prepare("SELECT * FROM produits ORDER BY id DESC");
        $publications->execute();

        $data_publications= $publications->fetchAll(PDO:: FETCH_OBJ);
        return $data_publications;
    }

}

?>