<?php
/* page des boissons */

$titre = "Boissons";
$page_active = "menu";

$style_page = '

    .grille-plats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .section-menu {
        padding: 80px 60px;
    }

    .section-menu-entete {
        text-align: center;
        margin-bottom: 50px;
    }

    .carte-plat {
        border: 1px solid rgba(201, 168, 76, 0.15);
        border-radius: 4px;
        overflow: hidden;
        transition: border-color 0.3s;
    }

    .carte-plat:hover {
        border-color: rgba(201, 168, 76, 0.4);
    }

    .plat-img {
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        background: #2A1000;
        overflow: hidden;
        position: relative;
    }

    .plat-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
    }

    .plat-img.boisson { background: #0A2E0A; }
    .plat-img.bissap  { background: #2E0022; }
    .plat-img.vin     { background: #001F2E; }

    .plat-info {
        padding: 20px;
    }

    .plat-nom {
        font-family: "Playfair Display", serif;
        font-size: 18px;
        color: #FFFFFF;
        margin-bottom: 8px;
    }

    .plat-desc {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.5);
        line-height: 1.6;
        margin-bottom: 14px;
    }

    .plat-pied {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .plat-etiquette {
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #C9A84C;
        border: 1px solid rgba(201, 168, 76, 0.35);
        padding: 3px 10px;
        border-radius: 2px;
    }

    .plat-prix {
        font-family: "Playfair Display", serif;
        font-size: 17px;
        color: #E8C87A;
        font-weight: 700;
    }

    .menu-nav {
        display: flex;
        justify-content: center;
        gap: 12px;
        padding: 30px 60px 0;
        flex-wrap: wrap;
    }

    @media (max-width: 900px) {
        .section-menu { padding: 60px 24px; }
        .grille-plats   { grid-template-columns: 1fr; }
        .menu-nav     { padding: 20px 24px 0; }
    }

';

require 'head.php';
require 'barre-nav.php';
?>

<div class="en-tete-page">
    <div class="en-tete-page-contenu">
        <span class="section-label">Restaurant NEMDO</span>
        <h1>Nos <em>Boissons</em></h1>
        <p>Pour se rafraîchir avec des saveurs locales</p>
    </div>
</div>

<!-- navigation entre sous-pages du menu -->
<div class="menu-nav">
    <a href="aperitif.php" class="btn-secondaire">Apéritifs</a>
    <a href="plats.php" class="btn-secondaire">Plats</a>
    <a href="boissons.php" class="btn-principal">Boissons</a>
    <a href="desserts.php" class="btn-secondaire">Desserts</a>
</div>


<section class="section-menu">
    <div class="section-menu-entete">
        <span class="section-label">Pour se rafraîchir</span>
        <h2 class="section-titre">Nos <em>Boissons</em></h2>
        <div class="separateur"><span class="separateur-icone">✦</span></div>
    </div>
    <div class="grille-plats">

        <div class="carte-plat">
            <div class="plat-img boisson"><img src="images/dolo.jpg" alt="calebasse de Tchapalo">calebasse de Tchapalo</div>
            <div class="plat-info">
                <h3 class="plat-nom">Tchapalo</h3>
                <p class="plat-desc">Le Tchapalo, c'est pas juste une bière — c'est la calebasse qui tourne, le soleil qui tape, et le quartier qui vit</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Alcool</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img bissap"><img src="images/bissap.jfif" alt="Jus de Bissap">Jus de Bissap</div>
            <div class="plat-info">
                <h3 class="plat-nom">Jus de Bissap</h3>
                <p class="plat-desc">Pétillant de fraîcheur et naturellement sucré, notre jus de bissap rouge vif éveille les sens et vous désaltère avec panache !</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Jus naturel</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img vin"><img src="images/vin.jpg" alt="Vin">Vin de palme</div>
            <div class="plat-info">
                <h3 class="plat-nom">Vin de palme</h3>
                <p class="plat-desc">Authentique et festif, notre vin de palme révèle un goût profond, doux, léger et inoubliable !</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Alcool</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img boisson"><img src="images/ananas.jfif" alt="Ananas">Jus d'ananas</div>
            <div class="plat-info">
                <h3 class="plat-nom">Jus d'ananas</h3>
                <p class="plat-desc">Savourez l’explosion tropicale du jus d’ananas : frais, naturellement sucré et plein de vitalité pour égayer chaque instant !</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Jus naturel</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
