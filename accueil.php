<?php
require __DIR__.'/header.php';
require_once __DIR__.'/base_connect/base.php';
require_once __DIR__.'/base_connect/commande.php';
$publications= affichage_publication();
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
  <h1 class="text-center text-dark p-5">Les recette en Ligne</h1>
    <main class="container">
        <div class="row justify-content-center">
            <div id="carouselExampleDark" class="carousel carousel-dark slide col-6">
              <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
              </div>
              <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="10000">
                  <img src="Unsplash/photo-1490645935967-10de6ba17061.avif" class="d-block w-100" alt="...">
                  <div class="carousel-caption d-none d-md-block">
                  <h3 class="text-warning">Publier vos recette en ligne</h3>
                  <h4 class="text-dark fw-bold">le gout de votre recette fascinera les gens</h4> 
                  </div>
                </div>
                <div class="carousel-item" data-bs-interval="2000">
                  <img src="Unsplash/premium_photo-1722686432977-c3aebea51b32.avif" class="d-block w-100" alt="...">
                  <div class="carousel-caption d-none d-md-block">
                  <h5 class="text-dark">Publier vos recette en ligne</h5>
                  <p class="text-white fw-bold">le gout de votre recette fascinera les gens</p>
                  </div>
                </div>
                <div class="carousel-item">
                  <img src="Unsplash/premium_photo-1722686432977-c3aebea51b32.avif" class="d-block w-100" alt="...">
                  <div class="carousel-caption d-none d-md-block">
                    <h5 class="text-dark">Publier vos recette en ligne</h5>
                    <p class="text-white fw-bold">le gout de votre recette fascinera les gens</p>
                  </div>
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
        </div>
        <h2 class="text-center p-3 text-dark">A propos du site</h2>
        <p class="text-center text-dark p-4">
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut ut optio quas consectetur nisi accusamus tenetur, illo vero quo aspernatur dicta accusantium nostrum corporis exercitationem officia ducimus voluptates maxime enim.
          Lorem ipsum dolor, sit amet consectetur adipisicing elit. In omnis voluptatum ducimus. Adipisci vitae necessitatibus, laboriosam quasi assumenda voluptates, quidem atque, quis alias hic molestiae earum. Repellat, pariatur sunt? Magnam.
          Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eveniet sint libero labore quisquam tenetur aperiam eum aliquam suscipit culpa at animi, harum voluptates quae id perspiciatis eius quia natus ea?
        </p>

        <?php if(isset($_SESSION['nom_utilisateur'])): ?>
        <h2 class="text-center p-5 text-white">Bienvenue <i class="text-dark"><?= $_SESSION['nom_utilisateur'] ?></i></h2><hr>
        <?php else: ?>
          <h2 class="text-center p-5 text-white">Bienvenue</h2><hr>
        <?php endif; ?>

        <?php foreach($publications as $publication): ?>
        <div class="container">

          <h1 class="text-dark text-center p-3"><?= $publication->nom_recette ?></h1>
          <img src="uploads/<?= $publication->image_recette ?>" class="img-fluid" alt="..." style="width: 100%; height: 500px;">
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header">
              <button class="accordion-button fs-5 text-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                INGREDIENTS #1
              </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <strong class="fs-5">Les ingredients que vous devez avoir.</strong>
                  <p>
                    <code class="text-success fw-bold fs-6"><?= $publication->ingredients ?></code>
                    <!-- <code class="text-info fw-bold fs-6">.accordion-body</code><br>
                    <code class="text-info fw-bold fs-6">.accordion-body</code><br>
                    <code class="text-info fw-bold fs-6">.accordion-body</code><br> -->
                  </p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
              <button class="accordion-button collapsed fs-5 text-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                COMMENT  FAIRE #2
              </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <!-- <strong>This is the second item's accordion body.</strong> -->
                  <p><?= $publication->description ?><br>
                    <code class="text-secondary fw-bold"><?= $publication->email ?></code>
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
        <?php endforeach; ?>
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