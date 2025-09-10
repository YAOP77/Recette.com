<?php
require __DIR__.'/header.php';
require_once __DIR__.'/base_connect/base.php';
require_once __DIR__.'/base_connect/commande.php';

if(isset($_POST['submit'])){
    if(empty($_POST['nom_utilisateur']) || empty($_POST['email']) || empty($_POST['mdp']) ||empty($_POST['cmdp'])){
        $erreur= "veuillez remplir tout les champs";
    } else {
        $utilisateur= htmlspecialchars(strip_tags(filter_input(INPUT_POST,'nom_utilisateur')));
        $email= htmlspecialchars(strip_tags(filter_input(INPUT_POST,'email')));
        $mdp= htmlspecialchars(strip_tags(filter_input(INPUT_POST,'mdp')));
        $cmdp= htmlspecialchars(strip_tags(filter_input(INPUT_POST,'cmdp')));

        if($mdp !== $cmdp){
            $erreur= "Les mots de passe ne sont pas identique";
        } else {
            $verify= $pdo->prepare("SELECT * FROM utilisateur WHERE email= :email");
            $verify->bindValue(':email', $email);
            $verify->execute();
    
            if($verify->rowCount() === 0){
                try {
                    incription($utilisateur, $email, $mdp, $cmdp);
                    header("location: accueil.php");
                } catch (PDOException $e) {
                    $erreur= "Erreur: ".$e->getMessage();
                }
            } else {
                $erreur= "L'email est déja utiliser";
            }
        }
    }
}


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
    <title>inscription</title>
</head>
<body>
    <main>
        <div class="container d-flex justify-content-center">
            <div class="col-5">
                <form method="POST" action="inscripton.php">
                    <legend class="d-flex justify-content-center fs-2 text-white pt-5" style="font-weight: bold;">S'inscrire</legend>
                    <div class="mb-3">
                        <label for="disabledTextInput" class="form-label text-white fs-5">Nom utilisateur</label>
                        <input type="text" name="nom_utilisateur" id="disabledTextInput" class="form-control" placeholder="Exemple">
                    </div>
                    <div class="mb-3">
                        <label for="disabledTextInput" class="form-label text-white fs-5">Adress Email</label>
                        <input type="email" name="email" id="disabledTextInput" class="form-control" placeholder="Exemple@gmail.com">
                    </div>
                    <div class="mb-3">
                        <label for="disabledTextInput" class="form-label text-white fs-5">Mot de passe</label>
                        <input type="password" name="mdp" id="disabledTextInput" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="disabledTextInput" class="form-label text-white fs-5">Confirmer mot de passe</label>
                        <input type="password" name="cmdp" id="disabledTextInput" class="form-control">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary" style="color: white; font-weight: bold">Je m'inscrire</button>
                    <?php if(!empty($erreur)): ?>
                    <p class="text-center fs-5 text-danger" style="font-weight: bold;">
                        <?= $erreur; ?>
                    </p>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </main>
</body>
</html>

<style>
  body {
    background: rgb(153,153,153);
    background: radial-gradient(circle, rgba(153,153,153,1) 0%, rgba(255,255,255,1) 100%);
  }
</style>

<!-- if(isset($_POST['submit'])){
    if(empty($_POST["nom_utilisateur"]) || empty($_POST["email"]) || empty($_POST["mdp"]) || empty($_POST["cmdp"])){
        $erreur= "Veuillez remplire tout les champs";
    } else {
        $nom= htmlspecialchars(strip_tags($_POST["nom_utilisateur"]));
        $email= htmlspecialchars(strip_tags($_POST["email"]));
        $mdp= htmlspecialchars(strip_tags($_POST["mdp"]));
        $cmdp= htmlspecialchars(strip_tags($_POST["cmdp"]));
    
        if($mdp !== $cmdp){
            $erreur= "Les mots de passe ne sont pas identiques";
        } else {
            $verification_email= $pdo->prepare("SELECT * FROM utilisateur WHERE email= :email");
            $verification_email->bindValue(':email', $email);
            $verification_email->execute();
            if($verification_email->rowCount() === 0){
                try {
                    incription($nom, $email, $mdp, $cmdp);
                    // header("location: accueil.php");
                } catch (PDOException $e) {
                    $erreur= "Erreur".$e->getMessage();
                }
            } else {
                $erreur= "Email existe déja";
            }
        }
    }
} -->