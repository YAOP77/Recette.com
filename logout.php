<?php  

if(session_status() === PHP_SESSION_NONE){
    session_start();
    session_destroy();
    
    header("location: accueil.php");
}

require_once __DIR__.'/base_connect/base.php';
?>