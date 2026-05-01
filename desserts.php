<?php
/* page des desserts */

$titre = "Desserts";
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

    .plat-img.degue   { background: #2E1200; }
    .plat-img.gateau  { background: #1A2E00; }
    .plat-img.salade  { background: #3B2200; }
    .plat-img.galettes { background: #2E1800; }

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
        <h1>Nos <em>Desserts</em></h1>
        <p>Pour finir en beauté</p>
    </div>
</div>

<!-- navigation entre sous-pages du menu -->
<div class="menu-nav">
    <a href="aperitif.php" class="btn-secondaire">Apéritifs</a>
    <a href="plats.php" class="btn-secondaire">Plats</a>
    <a href="boissons.php" class="btn-secondaire">Boissons</a>
    <a href="desserts.php" class="btn-principal">Desserts</a>
</div>

<section class="section-menu">
    <div class="section-menu-entete">
        <span class="section-label">Pour finir en beauté</span>
        <h2 class="section-titre">Nos <em>Desserts</em></h2>
        <div class="separateur"><span class="separateur-icone">✦</span></div>
    </div>
    <div class="grille-plats">

        <div class="carte-plat">
            <div class="plat-img degue"><img src="images/degue.jpg" alt="degue">Dèguê</div>
            <div class="plat-info">
                <h3 class="plat-nom">Dèguê</h3>
                <p class="plat-desc">Onctueux, crèmeuc et délicieusement parfumé, le Dèguê est la boisson-dessert lactée qui allie fraîcheur et douceur irrésistible.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Jus</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img gateau"><img src="images/gateau_patate.jpg" alt="gateau de patate">Gateau de patate douce</div>
            <div class="plat-info">
                <h3 class="plat-nom">Gateau de patate douce</h3>
                <p class="plat-desc">Moelleux et sucré à souhait, notre gâteau de patate douce réconforte à chaque bouchée avec un goût authentique d’Afrique.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Gateau</span>
                    <span class="plat-prix">800 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img salade"><img src="images/fruits.jfif" alt="Salade de fruits">Salade de fruits</div>
            <div class="plat-info">
                <h3 class="plat-nom">Salade de fruits</h3>
                <p class="plat-desc">Rafraîchissante et colorée, notre salade de fruits fond dans la bouche pour un éclat de vitamines et de douceur naturelle.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Salade</span>
                    <span class="plat-prix">400 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img galettes"><img src="images/galettes.jfif" alt="galettes">Galettes de petit mil</div>
            <div class="plat-info">
                <h3 class="plat-nom">Galettes de petit mil</h3>
                <p class="plat-desc">Croquez dans nos galettes dorées au petit mil, légères et savoureuses, parfaites pour un encas nutritif et plein de tradition.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Gateau</span>
                    <span class="plat-prix"> 500 F</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
