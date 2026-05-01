<?php
/* page a propos */

$titre = "À propos";
$page_active = "apropos";

$style_page = '

    .histoire {
        padding: 100px 60px;
    }

    .histoire-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: start;
        max-width: 1100px;
        margin: 0 auto;
    }

    .histoire-text p {
        font-size: 17px;
        line-height: 1.9;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 22px;
    }

    .histoire-text p strong {
        color: #E8C87A;
    }

    /* la carte citation qui reste en haut quand on scroll */
    .citation-card {
        background: #2A1000;
        border: 1px solid rgba(201, 168, 76, 0.2);
        border-top: 3px solid #C9A84C;
        border-radius: 4px;
        padding: 40px 32px;
        text-align: center;
        position: sticky;
        top: 100px;
    }

    .citation-number {
        font-family: "Playfair Display", serif;
        font-size: 72px;
        font-weight: 900;
        color: #C9A84C;
        opacity: 0.12;
        line-height: 1;
        margin-bottom: -16px;
    }

    .citation-texte {
        font-family: "Playfair Display", serif;
        font-size: 19px;
        font-style: italic;
        color: #E8C87A;
        line-height: 1.6;
    }

    .citation-auteur {
        font-size: 12px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.35);
        margin-top: 18px;
    }

    /* section valeurs */
    .valeurs {
        padding: 80px 60px;
        border-top: 1px solid rgba(201, 168, 76, 0.1);
    }

    .valeurs-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .valeurs-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .valeur-card {
        border: 1px solid rgba(201, 168, 76, 0.15);
        border-radius: 4px;
        padding: 32px 24px;
        text-align: center;
    }


    .valeur-titre {
        font-family: "Playfair Display", serif;
        font-size: 19px;
        color: #C9A84C;
        margin-bottom: 10px;
    }

    .valeur-desc {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.5);
        line-height: 1.7;
    }

    @media (max-width: 900px) {
        .histoire       { padding: 70px 24px; }
        .histoire-grid  { grid-template-columns: 1fr; gap: 40px; }
        .citation-card  { position: static; }
        .valeurs        { padding: 60px 24px; }
        .valeurs-grid   { grid-template-columns: 1fr; }
    }

';

require 'head.php';
require 'barre-nav.php';
?>

<div class="en-tete-page">
    <div class="en-tete-page-contenu">
        <span class="section-label">Restaurant NEMDO</span>
        <h1>Notre <em>Histoire</em></h1>
        <p>Qui sommes-nous et pourquoi on fait ca</p>
    </div>
</div>

<section class="histoire">
    <div class="histoire-grid">

        <div class="histoire-text">
            <span class="section-label">Notre histoire</span>
            <h2 class="section-titre">Une cuisine <em>faite avec amour</em></h2>
            <p>Vous êtes à la recherche de <strong>délicieuses recettes burkinabè</strong> ? Vous trouverez votre bonheur ici.</p>
            <p>Burkinabè dans l'âme, j'ai grandi bercé par les arômes envoûtants des plats préparés par ma mère. Chaque visite était une fête des sens, un voyage culinaire au cœur de notre culture.</p>
            <p>Etant un burkinabè à part entière, j'ai toujours aimé les bons petits plats que me faisait ma mère et c'est encore avec grand appétit que je dévore les plats qu'elle me prépare lors de mes visites.</p>
            <p>Je vous présente sur ce site quelques <strong>plats que j'ai eu à goûter</strong>, que ce soit chez moi ou ailleurs lors de mes périples.</p>
            <p>Détrompez-vous, je suis également un <strong>bon cuisinier</strong>, habitué depuis le jeune âge. Merci de laisser des commentaires et pourquoi pas vos propres recettes !</p>
        </div>

        <div>
            <div class="citation-card">
                <p class="citation-texte">"La cuisine est l'art de transformer des instants en souvenirs inoubliables."</p>
                <p class="citation-auteur">— Le Chef, Vinsmoke Sanji</p>
            </div>
        </div>

    </div>
</section>

<section class="valeurs">
    <div class="valeurs-header">
        <span class="section-label">Ce qui nous définit</span>
        <h2 class="section-titre">Nos <em>Valeurs</em></h2>
        <div class="separateur"><span class="separateur-icone">✦</span></div>
    </div>
    <div class="valeurs-grid">

        <div class="valeur-card">
            <h3 class="valeur-titre">Authenticité</h3>
            <p class="valeur-desc">Nos recettes sont transmises de génération en génération. Pas de compromis sur les saveurs originales du Burkina.</p>
        </div>

        <div class="valeur-card">
            <h3 class="valeur-titre">Passion</h3>
            <p class="valeur-desc">Ici, on nourrit l’âme autant que l’estomac. Tout le monde a sa place dans notre restaurant</p>
        </div>

        <div class="valeur-card">
            <h3 class="valeur-titre">Partage</h3>
            <p class="valeur-desc">La nourriture ça rassemble. Venez en famille, entre amis, ou seul : vous êtes les bienvenus.</p>
        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
