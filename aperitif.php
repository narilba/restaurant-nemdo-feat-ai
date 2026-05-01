<?php
/* page des apéritifs */

$titre = "Apéritifs";
$page_active = "menu";

$style_page = '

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

    .plat-img.chitoumou  { background: #2A1A00; }
    .plat-img.criquets   { background: #1A2A00; }
    .plat-img.alloco     { background: #2A001A; }
    .plat-img.pastels    { background: #001A2A; }
    .plat-img.patate     { background: #1A0A2A; }
    .plat-img.arachide   { background: #2A1A0A; }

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
        <h1>Nos <em>Apéritifs</em></h1>
        <p>Pour bien commencer le repas</p>
    </div>
</div>


<div class="menu-nav">
    <a href="aperitif.php" class="btn-principal">Apéritifs</a>
    <a href="plats.php" class="btn-secondaire">Plats</a>
    <a href="boissons.php" class="btn-secondaire">Boissons</a>
    <a href="desserts.php" class="btn-secondaire">Desserts</a>
</div>


<!-- navigation entre sous-pages du menu -->

<section class="section-menu">
    <div class="section-menu-entete">
        <span class="section-label">Pour commencer</span>
        <h2 class="section-titre">Nos <em>Apéritifs</em></h2>
        <div class="separateur"><span class="separateur-icone">✦</span></div>
    </div>
    <div class="grille-plats">

        <div class="carte-plat">
            <div class="plat-img chitoumou"><img src="images/chitoumou.jfif" alt="Chitoumou frits">Chitoumou frits</div>
            <div class="plat-info">
                <h3 class="plat-nom">Chitoumou frits</h3>
                <p class="plat-desc">Croustillantes, pimentées, addictives — les chips de chitoumou, le snack burkinabè qui surprend et qu'on ne lâche plus.</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img criquets"><img src="images/criquets.jfif" alt="Chips de Criquets">Criquets frits</div>
            <div class="plat-info">
                <h3 class="plat-nom">Criquets frits</h3>
                <p class="plat-desc">Du croquant, du piment, du caractère — les criquets en chips, l'apéritif qui ose et qui conquiert. <br><br></p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">1 000 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img alloco"><img src="images/alloco.jfif" alt="alloco">Alloco</div>
            <div class="plat-info">
                <h3 class="plat-nom">Alloco</h3>
                <p class="plat-desc">Le croustillant doré de la banane plantain : le plat de rue ivoirien qui crée l'addiction dès la première bouchée. <br><br></p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">1 500 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img pastels"><img src="images/pastels.jpg" alt="Pastels">Pastels</div>
            <div class="plat-info">
                <h3 class="plat-nom">Pastels</h3>
                <p class="plat-desc">Une pâte dorée et croustillante qui cache en son cœur une farce généreuse et épicée — la bouchée qui fait voyager à chaque croque..</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">1 500 F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img patate"><img src="images/frites1.jpg" alt="Frites">Frites de patate douce</div>
            <div class="plat-info">
                <h3 class="plat-nom">Frites de patate douce</h3>
                <p class="plat-desc">Plus gourmandes que les frites classiques, elles séduisent par leur douceur naturelle enveloppée d'un croustillant irrésistible..</p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">1 000F</span>
                </div>
            </div>
        </div>

        <div class="carte-plat">
            <div class="plat-img arachide"><img src="images/arachide.jpg" alt="Cacahuètes caramélisées">Cacahuètes caramélisées</div>
            <div class="plat-info">
                <h3 class="plat-nom">Cacahuètes caramélisées</h3>
                <p class="plat-desc">L'alliance parfaite du croquant et du sucré, une poignée suffit pour ne plus pouvoir s'arrêter. <br><br></p>
                <div class="plat-pied">
                    <span class="plat-etiquette">Apéritif</span>
                    <span class="plat-prix">500F</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
