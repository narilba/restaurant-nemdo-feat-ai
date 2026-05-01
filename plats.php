<?php
/* page des plats */

$titre = "Plats";
$page_active = "menu";

$style_page = '

    /* grille des cartes */
    .grille-plats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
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

    .plat-img.poulet    { background: #3B1500; }
    .plat-img.porc      { background: #2E0A0A; }
    .plat-img.grenouilles { background: #3B1F0A; }
    .plat-img.serpent   { background: #3B0A0A; }
    .plat-img.boyaux    { background: #2E1F00; }
    .plat-img.boeuf     { background: #1F1F1F; }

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

    /* liens de navigation entre les sous-pages menu */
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
        <h1>Nos <em>Plats</em></h1>
        <p>Des recettes authentiques du Burkina Faso</p>
    </div>
</div>

<!-- navigation entre sous-pages du menu -->
<div class="menu-nav">
    <a href="aperitif.php" class="btn-secondaire">Apéritifs</a>
    <a href="plats.php" class="btn-principal">Plats</a>
    <a href="boissons.php" class="btn-secondaire">Boissons</a>
    <a href="desserts.php" class="btn-secondaire">Desserts</a>
</div>


<section class="section-menu">
    <div class="section-menu-entete">
        <span class="section-label">À la carte</span>
        <h2 class="section-titre">Nos <em>Plats</em></h2>
        <div class="separateur"><span class="separateur-icone">✦</span></div>
    </div>
    <div class="grille-plats">

        <div class="carte-plat">
            <div class="plat-img poulet"><img src="images/poulet.jpg" alt="poulet bicyclette"></div>
            <div class="plat-info">
                <h3 class="plat-nom">Poulet Bicyclette</h3>
                <p class="plat-desc">Le poulet qui a couru, ça se goûte — ferme, fumé, épicé, inoubliable.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Grillade</span>
                    <span class="plat-prix">5 500 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img porc"><img src="images/porc.jpeg" alt="porc au four"></div>
            <div class="plat-info">
                <h3 class="plat-nom">Porc au Four au rabilé</h3>
                <p class="plat-desc">Du porc fondant cuit au four, nappé de rabilé : la sauce qui brûle bien et dont on redemande.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Grillade</span>
                    <span class="plat-prix">2 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img grenouilles"><img src="images/grenouilles.jfif" alt="Grenouilles">Grenouilles panées</div>
            <div class="plat-info">
                <h3 class="plat-nom">Grenouilles panées</h3>
                <p class="plat-desc">Grenouilles épicée façon Zorgo : en goûter une, c'est ne plus pouvoir s'arrêter. <br></p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Grillade</span>
                    <span class="plat-prix">500 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img serpent"><img src="images/serpent.jfif" alt=""></div>
            <div class="plat-info">
                <h3 class="plat-nom">Soupe de serpent</h3>
                <p class="plat-desc">Ne vous fiez pas au nom du plat, vous serez surpris d'être étonné !</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Plat de soupe</span>
                    <span class="plat-prix">3 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img boyaux"><img src="images/boyaux.jpg" alt="Soupe de Boyaux">Soupe de Boyaux</div>
            <div class="plat-info">
                <h3 class="plat-nom">Soupe de Boyaux</h3>
                <p class="plat-desc">La soupe qui ne ment pas : boyaux de bœuf, épices franches, saveur brute du Burkina.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">soupe</span>
                    <span class="plat-prix">2 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img boeuf"><img src="images/boeuf.jpg" alt="Grillade de Boeuf">Grillade de Boeuf</div>
            <div class="plat-info">
                <h3 class="plat-nom">Grillade de bœuf</h3>
                <p class="plat-desc">Le cuisinier fait tout : le reste, c'est juste du bon bœuf burkinabè.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Grillade</span>
                    <span class="plat-prix">5 000 F</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
