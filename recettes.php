<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require __DIR__.'/header.php';
require_once __DIR__.'/base_connect/base.php';

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['email'])) {
    $utilisateur = $_SESSION['email']; // Récupérer l'ID de l'utilisateur connecté

    // Préparer la requête SQL pour récupérer les recettes de l'utilisateur
    $table_recette = [];
    $voir_recettes = $pdo->prepare("SELECT * FROM recettes WHERE email = :email ORDER BY id DESC");
    $voir_recettes->bindParam(':email', $utilisateur, PDO::PARAM_INT);
    $voir_recettes->execute();

    // Si des recettes existent, les récupérer
    if($voir_recettes->rowCount() > 0){
        $table_recette = $voir_recettes->fetchAll(PDO::FETCH_OBJ);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <title>Mes recettes</title>
</head>
<body>
    <h1 class="text-dark p-4 text-center">Vos publications</h1>
    
    <?php if(!empty($table_recette)): ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nom de la recette</th>
                <th scope="col">Image</th>
                <th scope="col">Ingrédients</th>
                <th scope="col">Description</th>
                <th scope="col">Modifier</th>
                <th scope="col">Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($table_recette as $recette): ?>
            <tr>
                <th scope="row"><?= $recette->id ?></th>
                <td><?= htmlspecialchars($recette->nom_recette) ?></td>
                <td><img src="uploads/<?= htmlspecialchars($recette->image_recette) ?>" style="object-fit: contain;" width="100%" height="250px" alt="image de la recette"></td>
                <td><?= htmlspecialchars(substr($recette->ingredients, 0,50)) ?></td>
                <td><?= htmlspecialchars(substr($recette->description, 0,50)) ?>...</td>

                <td><a href="" title="modifier"><i class="fa-solid fa-pen-to-square fa-lg" style="color: #004bcc;"></i></a></td>
                <td><a href="suppresion.php?id=<?= $recette->id ?>" title="supprimer"><i class="fa-solid fa-delete-left fa-lg" style="color: #e60000;"></i></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p class="text-center">Vous n'avez publié aucune recette.</p>
    <?php endif; ?>
</body>
</html>

<style>
  body {
    background: rgb(153,153,153);
    background: radial-gradient(circle, rgba(153,153,153,1) 0%, rgba(255,255,255,1) 100%);
  }
</style>