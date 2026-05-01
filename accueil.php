<?php
/* page daccueil */

$titre = "Accueil";
$page_active = "accueil";

$style_page = '

    /* section banniere */
    .banniere {
        height: 100vh;
        min-height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: #2A1000;
        padding: 0 20px;
        position: relative;
    }

    .banniere-contenu {
        animation: fadeInUp 1s ease forwards;
    }

    .banniere-label {
        display: inline-block;
        font-size: 13px;
        letter-spacing: 6px;
        text-transform: uppercase;
        color: #C9A84C;
        margin-bottom: 24px;
    }

    .banniere-titre {
        font-family: "Playfair Display", serif;
        font-size: clamp(48px, 8vw, 100px);
        font-weight: 900;
        line-height: 1;
        color: #FFFFFF;
        margin-bottom: 16px;
    }

    .banniere-titre .accent {
        color: #C9A84C;
        font-style: italic;
    }

    .banniere-sous-titre {
        font-size: clamp(16px, 2.5vw, 22px);
        color: rgba(255, 255, 255, 0.55);
        font-style: italic;
        margin-bottom: 40px;
    }

    .banniere-boutons {
        display: inline-flex;
        gap: 16px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .scroll-indicator::after {
        content: "";
        width: 1px;
        height: 36px;
        background: rgba(201, 168, 76, 0.3);
    }

    /* les 3 cartes raccourcis */
    .raccourcis {
        padding: 80px 60px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .raccourci-carte {
        border: 1px solid rgba(201, 168, 76, 0.15);
        border-radius: 4px;
        padding: 36px 28px;
        text-align: center;
        transition: border-color 0.3s;
    }

    .raccourci-carte:hover {
        border-color: rgba(201, 168, 76, 0.4);
    }

    .raccourci-icone {
        width: 64px;
        height: 64px;
        margin: 0 auto 14px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 50%;
        border: 1px solid rgba(201, 168, 76, 0.3);
    }

    .raccourci-icone img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .raccourci-titre {
        font-family: "Playfair Display", serif;
        font-size: 20px;
        color: #FFFFFF;
        margin-bottom: 10px;
    }

    .raccourci-desc {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.5);
        line-height: 1.7;
        margin-bottom: 22px;
    }

    @media (max-width: 900px) {
        .raccourcis { grid-template-columns: 1fr; padding: 60px 24px; }
    }

';

require 'head.php';
require 'barre-nav.php';
?>

<section class="banniere">
    <div class="banniere-contenu">
        <span class="banniere-label">Cuisine Burkinabè Authentique</span>
        <h1 class="banniere-titre">Restau<span class="accent">rant</span><br>NEMDO</h1>
        <p class="banniere-sous-titre">Restaurant NEMDO, la viande sous toutes ses formes</p>
        <div class="banniere-boutons">
            <a href="plats.php" class="btn-principal">Voir le Menu</a>
            <a href="apropos.php" class="btn-secondaire">Notre Histoire</a>
        </div>
    </div>
</section>

<div class="raccourcis">

    <div class="raccourci-carte">
        <div class="raccourci-icone"><img src="images/plate.jpg" alt="Couverts"></div>
        <h3 class="raccourci-titre">Notre Menu</h3>
        <p class="raccourci-desc">Découvrez nos plats burkinabè, nos boissons locales et nos desserts faits maison. <br><br></p>
        <a href="aperitif.php" class="btn-secondaire">Voir le menu</a>
    </div>

    <div class="raccourci-carte">
        <div class="raccourci-icone"><img src="images/chef.jpg" alt="Chapeau de chef cuisinier"></div>
        <h3 class="raccourci-titre">Notre Histoire</h3>
        <p class="raccourci-desc">Qui sommes-nous ? Découvrez l'histoire du restaurant et la passion qui nous anime. <br><br></p>
        <a href="apropos.php" class="btn-secondaire">En savoir plus</a>
    </div>

    <div class="raccourci-carte">
        <div class="raccourci-icone"><img src="images/calendrier2.jpg" alt="Calendrier"></div>
        <h3 class="raccourci-titre">Réserver</h3>
        <p class="raccourci-desc">Réservez votre table en ligne, c'est rapide et gratuit. On vous attend ! <br><br></p>
        <a href="reservation.php" class="btn-principal">Réserver maintenant</a> <br><br>
    </div>

</div>

<?php require 'footer.php'; ?>
