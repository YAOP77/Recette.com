<?php
require __DIR__.'/header.php';
require_once __DIR__.'/base_connect/base.php';
require_once __DIR__.'/base_connect/commande.php';

if(!isset($_SESSION['nom_utilisateur'])){
    header("location: login.php");
} else {
    $_SESSION['nom_utilisateur']= $_SESSION['nom_utilisateur'];
}

// print_r($_POST);

if(isset($_POST['submit'])){
    if(empty($_POST['nom_recette']) || empty($_POST['ingredients']) || empty($_POST['email']) || empty($_POST['description']) || !isset($_FILES['image_recette'])){
        $erreur= "Veuillez remplire tout lrs champs";
    } else {
        if($_FILES['image_recette']['error'] !== 0){
            $erreur= "Errer lors du téléchargement du fichier";
        } else {
            if($_FILES['image_recette']['size'] > 2000000){
                $erreur= "Fichier trop volumineux, le fichier a télécharger doit faire moins de 2Mo";
            } else {
                $files_info= pathinfo($_FILES['image_recette']['name']);
                $extension= $files_info['extension'];
                $extensions_valide= ['jpg','png','jpeg'];

                if(!in_array($extension, $extensions_valide)) {
                    $erreur= "L'extension {$extension} du fichier n'est pas autorisé seul ( jpg,png,jpeg ) sont autorisés";
                } else {
                    $dir= __DIR__.'/uploads/';
                    if(!is_dir($dir)){
                        $erreur= "Le dossier n'existe pas";
                    } else {
                        move_uploaded_file($_FILES['image_recette']['tmp_name'], $dir.basename($_FILES['image_recette']['name']));

                        $nom_recette= htmlspecialchars(strip_tags($_POST['nom_recette']));
                        $image_recette= htmlspecialchars(strip_tags($_FILES['image_recette']['name']));
                        $ingredients_recette= htmlspecialchars(strip_tags($_POST['ingredients']));
                        $email_recette= htmlspecialchars(strip_tags($_POST['email']));
                        $description_recette= htmlspecialchars(strip_tags($_POST['description']));

                        try {
                            publication_recette($nom_recette, $image_recette, $ingredients_recette, $email_recette, $description_recette);
                            header("location: accueil.php");
                        } catch (PDOException $e) {
                            $erreur= "ERREUR".$e->getMessage();
                        }
                    }
                }
            }
        }
    }
}

// var_dump($image_recette);
// var_dump($email_recette);
// var_dump($nom_recette);
// var_dump($description_recette);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Publication</title>
</head>
<body>
<div class="container">
        <form method="POST" action="publication.php" enctype="multipart/form-data">
            <legend class="mb-5 d-flex justify-content-center fs-2 text-white" style="font-weight: bold;">Publier une recette</legend>
            <div class="mb-3">
                <label for="disabledTextInput" class="form-label text-white fs-5">Nom de la recette</label>
                <input type="text" name="nom_recette" id="disabledTextInput" class="form-control">
            </div>
            <div class="mb-3">
                <label for="disabledTextInput" class="form-label text-white fs-5">Telechargé une image de la recette</label>
                <input type="file" name="image_recette" id="disabledTextInput" class="form-control" placeholder="Exemple">
            </div>
            <div class="mb-3">
                <label for="disabledTextInput" class="form-label text-white fs-5">Donner les ingredients</label>
                <input type="text" name="ingredients" id="disabledTextInput" class="form-control" placeholder="Exemple">
            </div>
            <div class="mb-3">
                <label for="disabledTextInput" class="form-label text-white fs-5">Email</label>
                <input type="email" name="email" id="disabledTextInput" class="form-control">
            </div>
            <div class="mb-3">
                <label for="disabledTextInput" class="form-label text-white fs-5">Description</label>
                <textarea class="form-control" name="description" id="description"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary" style="color: white; font-weight: bold">Publier cette recette</button>
            <?php if(!empty($erreur)): ?>
                <p class="text-danger fs-5 text-center fw-bold">
                    <?= $erreur; ?>
                </p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>

<style>
  body {
    background: rgb(153,153,153);
    background: radial-gradient(circle, rgba(153,153,153,1) 0%, rgba(255,255,255,1) 100%);
  }
</style>

<!-- if(isset($_POST['submit'])){
    if(empty($_POST['nom_recette']) || empty($_POST['email']) || empty($_POST['description']) || !isset($_FILES['image_recette'])){
        $erreur= "Veuillez remplir tout les champs";
    } else {
        if($_FILES['image_recette']['error'] === 0) {
            if($_FILES['image_recette']['size'] > 2000000) {
                $erreur= "Le fichier télécharger un trop volumineux
                vous ne pouvez pas télécharger un ficher de plus de 2Mo";
            } else {
                $files_info= pathinfo($_FILES['image_recette']['name']);
                $extensions= $files_info['extension'];
                $extensions_valide= ['jpg','jpeg','png'];
    
                if(!in_array($extensions, $extensions_valide)){
                    $erreur= "L'extension {$extensions} n'est pas autorisé seul les extensions ('jpg','jpeg','pnj') sont autorisés.";
                } else {
                    $n_recette= htmlspecialchars(strip_tags($_POST['nom_recette']));
                    $image_recette= htmlspecialchars(strip_tags($_FILES['image_recette']['name']));
                    $ingredients_recette= htmlspecialchars(strip_tags($_POST['ingredients']));
                    $email_recette= htmlspecialchars(strip_tags($_POST['email']));
                    $description_recette= htmlspecialchars(strip_tags($_POST['description']));

                    $dir= __DIR__.'/uploads/';
                    
                    if(!is_dir($dir)){
                        $erreur= "le Dossier Uploads ,'existe pas";
                    } else {
                        try {
                            move_uploaded_file($_FILES['image_recette']['tmp_name'], $dir.basename($_FILES['image_recette']['name']));
                            publication_recette($n_recette, $image_recette, $ingredients_recette, $email_recette, $description_recette);

                            header("location: accueil.php");
                        } catch (PDOException $e) {
                            $erreur= "Erreur: ".$e->getMessage();
                        }
                    }
                }
            }
        } else  {
            $erreur= "Erreur lors du téléchargement du fichier";
        }
    }
} -->