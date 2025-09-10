<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once __DIR__.'/base_connect/base.php';
require_once __DIR__.'/base_connect/commande.php';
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
    <title>Accueil</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-dark">
            <div class="container-fluid">
                <a class="navbar-brand text-dark p-3" href="accueil.php">Recette.com</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarNavDropdown">
                <?php if(!isset($_SESSION['nom_utilisateur'])): ?>
                <ul class="navbar-nav gap-4">
                    <li class="nav-item">
                        <a class="nav-link text-dark active" aria-current="page" href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark active" aria-current="page" href="publication.php">Publier une recette</a>
                    </li>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="inscripton.php">S'inscrire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="login.php">Se connecter</a>
                    </li>
                    <?php else: ?>
                    <ul class="navbar-nav gap-4">
                        <li class="nav-item">
                            <a class="nav-link text-dark active" aria-current="page" href="accueil.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark active" aria-current="page" href="publication.php">Publier une recette</a>
                        </li>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="recettes.php">Mes recettes</a>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="logout.php">Deconnexion</a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
    </nav>
    </header>
</body>
</html>
<!-- 
<style>
    .container-fluid {
        background: rgb(2,0,36);
        background: linear-gradient(90deg, rgba(2,0,36,1) 0%, rgba(9,9,121,1) 89%, rgba(0,212,255,1) 100%);
    }

    <li class="nav-item dropdown">
        <a class="nav-link dropdown text-white-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Dropdown link
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
        </ul>
    </li>
    </ul> -->
</style>

