<?php
$localhost= 'localhost';
$username= 'root';
$password= '';
$mydb_name= 'base_recette';

try {
    $pdo= new PDO('mysql:dbname='.$mydb_name.';host='.$localhost, $username,$password);
    $pdo->setAttribute(PDO:: ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
    // echo "Connexion";
} catch (PDOException $e) {
    echo "Erreur".$e->getMessage();
}
?>