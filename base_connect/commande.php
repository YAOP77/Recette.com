<?php

function incription($nom, $email, $mdp, $cmdp){
    if(require(__DIR__."/base.php")){
        $inscription= $pdo->prepare("INSERT INTO utilisateur (nom_utilisateur, email, mdp, cmdp) VALUES (:nom_utilisateur, :email, :mdp, :cmdp)");
        $inscription->bindValue(':nom_utilisateur',$nom);
        $inscription->bindValue(':email',$email);
        $inscription->bindValue(':mdp',password_hash($mdp, PASSWORD_DEFAULT));
        $inscription->bindValue(':cmdp',password_hash($cmdp, PASSWORD_DEFAULT));
        $inscription->execute();
        $inscription->closeCursor();
    }
}

function publication_recette($nom_recette, $image_recette, $ingredients, $email, $description){
    if(require(__DIR__.'/base.php')){
        $recette= $pdo->prepare("INSERT INTO recettes (nom_recette, image_recette, ingredients, email, description) VALUES (:nom_recette, :image_recette, :ingredients, :email, :description)");

        $recette->bindValue(':nom_recette',$nom_recette);
        $recette->bindValue(':image_recette',$image_recette);
        $recette->bindValue(':ingredients',$ingredients);
        $recette->bindValue(':email',$email);
        $recette->bindValue(':description',$description);
        $recette->execute();
    }
}


function affichage_publication(){
    if(require(__DIR__.'/base.php')){
        $affichage= $pdo->prepare("SELECT * FROM recettes ORDER BY id DESC");
        $affichage->execute();

        $data_affiche= $affichage->fetchAll(PDO:: FETCH_OBJ);
        return $data_affiche;
    }
}

function affiche_id($id){
    if(require(__DIR__.'/base.php')){
        $affiche_id= $pdo->prepare("SELECT * FROM recettes WHERE id= ?");
        $affiche_id->execute([$id]);

        if($affiche_id->rowCount() > 0){
            $voir_id= $affiche_id->fetchAll(PDO:: FETCH_OBJ);
            return $voir_id;
        }
        $affiche_id->closeCursor();
    }
}

function modification ($id ,$nom_recette, $image_recette, $ingredients, $email, $description){
    if(require(__DIR__.'/base.php')){
        $modification= $pdo->prepare("UPDATE recettes SET id= :id ,nom_recette= :nom_recette, image_recette= :image_recette, ingredients= :ingredients, email= :email, description= :description");
        $modification-> bindValue(":id", $id);
        $modification-> bindValue(":nom_recette", $nom_recette);
        $modification-> bindValue(":image_recette", $image_recette);
        $modification-> bindValue(":ingredients", $ingredients);
        $modification-> bindValue(":email", $email);
        $modification-> bindValue(":description", $description);
        $modification->execute();
        $modification->closeCursor();
    }
}

function suppression ($id){
    if(require(__DIR__.'/base.php')){
        $supprimer= $pdo->prepare("DELETE FROM recettes WHERE id= ?");
        $supprimer->execute([$id]);
    }
}