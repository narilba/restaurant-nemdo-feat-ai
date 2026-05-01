<?php
/* page de reservation */

$titre = "Réservation";
$page_active = "reservation";

$style_page = '

    .reservation-section {
        padding: 100px 60px;
    }

    /* formulaire a gauche, infos a droite */
    .reservation-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: start;
        max-width: 1100px;
        margin: 0 auto;
    }

    .formulaire-reservation {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .groupe-champ {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .groupe-champ libelle {
        font-size: 12px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #C9A84C;
    }

    .groupe-champ input,
    .groupe-champ select,
    .groupe-champ textarea {
        background: #2A1000;
        border: 1px solid rgba(201, 168, 76, 0.25);
        border-radius: 3px;
        padding: 13px 15px;
        font-family: "Cormorant Garamond", serif;
        font-size: 16px;
        color: #FDF6E3;
        width: 100%;
        outline: none;
        appearance: none;
        transition: border-color 0.3s;
    }

    .groupe-champ input:focus,
    .groupe-champ select:focus,
    .groupe-champ textarea:focus {
        border-color: #C9A84C;
    }

    .groupe-champ input::placeholder,
    .groupe-champ textarea::placeholder {
        color: rgba(255, 255, 255, 0.2);
    }

    /* options du select en fonce sinon on voit rien */
    .groupe-champ select option {
        background: #1A0A00;
        color: #FDF6E3;
    }

    .groupe-champ textarea {
        resize: vertical;
        min-height: 90px;
    }

    /* deux champs cote a cote */
    .ligne-champ {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .btn-envoyer {
        padding: 16px;
        background: #8B0000;
        color: #FFFFFF;
        font-family: "Cormorant Garamond", serif;
        font-size: 15px;
        letter-spacing: 3px;
        text-transform: uppercase;
        border-radius: 2px;
        border: none;
        cursor: pointer;
        transition: background 0.3s;
        width: 100%;
        margin-top: 6px;
    }

    .btn-envoyer:hover {
        background: #C0392B;
    }

    .note-formulaire {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.3);
        font-style: italic;
        text-align: center;
    }

    /* infos a droite */
    .infos-pratiques {
        display: flex;
        flex-direction: column;
        gap: 20px;
        position: sticky;
        top: 100px;
    }

    .carte-info {
        background: #2A1000;
        border: 1px solid rgba(201, 168, 76, 0.15);
        border-radius: 4px;
        padding: 24px;
    }

    .carte-info-titre {
        font-family: "Playfair Display", serif;
        font-size: 17px;
        color: #C9A84C;
        margin-bottom: 14px;
    }

    .info-ligne {
        display: flex;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 14px;
    }

    .info-ligne:last-child { border-bottom: none; }
    .info-ligne .libelle    { color: rgba(255, 255, 255, 0.4); }
    .info-ligne .valeur   { color: #E8C87A; }

    .note-formulaire {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.3);
        font-style: italic;
        text-align: center;
    }

    @media (max-width: 900px) {
        .reservation-section { padding: 70px 24px; }
        .reservation-grid    { grid-template-columns: 1fr; gap: 50px; }
        .infos-pratiques     { position: static; }
        .ligne-champ            { grid-template-columns: 1fr; }
    }

';

require 'head.php';
require 'barre-nav.php';

?>

<div class="en-tete-page">
    <div class="en-tete-page-contenu">
        <span class="section-label">Restaurant NEMDO</span>
        <h1>Réserver <em>une table</em></h1>
        <p>On sera ravis de vous accueillir !</p>
    </div>
</div>

<section class="reservation-section">
    <div class="reservation-grid">

        <!-- formulaire de réservation -->
        <div>
            <span class="section-label">Votre réservation</span>
            <h2 class="section-titre">Remplissez <em>le formulaire</em></h2>

            <form class="formulaire-reservation" action="reservation.php" method="POST">

                    <div class="ligne-champ">
                        <div class="groupe-champ">
                            <label for="prenom">Prénom</label>
                            <input type="text" id="prenom" name="prenom" placeholder="Votre prénom">
                        </div>
                        <div class="groupe-champ">
                            <label for="nom">Nom</label>
                            <input type="text" id="nom" name="nom" placeholder="Votre nom">
                        </div>
                    </div>

                    <div class="groupe-champ">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                    </div>

                    <div class="groupe-champ">
                        <label for="telephone">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" placeholder="+226 00 00 00 00">
                    </div>

                    <div class="ligne-champ">
                        <div class="groupe-champ">
                            <label for="date">Date</label>
                            <input type="text" id="date" name="date" placeholder="ex : jj/mm/aa">
                        </div>
                        <div class="groupe-champ">
                            <label for="heure">Heure</label>
                            <input type="text" id="heure" name="heure" placeholder="ex : hh:mm">
                        </div>
                    </div>

                    <div class="groupe-champ">
                        <label for="personnes">Nombre de personnes</label>
                        <input type="number" id="personnes" name="personnes" placeholder="ex : 4">
                    </div>

                    <div class="groupe-champ">
                        <label for="message">Message (optionnel)</label>
                        <textarea id="message" name="message" placeholder="Allergies, occasion spéciale..."></textarea>
                    </div>

                    <button type="button" class="btn-envoyer">Confirmer la réservation</button>
                    <p class="note-formulaire">Confirmation par email ou téléphone sous 24h.</p>

                </form>
        </div>

        <!-- infos pratiques -->
        <div class="infos-pratiques">

            <div class="carte-info">
                <h3 class="carte-info-titre">Horaires</h3>
                <div class="info-ligne">
                    <span class="libelle">Lundi — Vendredi</span>
                    <span class="valeur">11h — 22h</span>
                </div>
                <div class="info-ligne">
                    <span class="libelle">Samedi</span>
                    <span class="valeur">10h — 23h</span>
                </div>
                <div class="info-ligne">
                    <span class="libelle">Dimanche</span>
                    <span class="valeur">10h — 21h</span>
                </div>
            </div>

            <div class="carte-info">
                <h3 class="carte-info-titre">Adresse</h3>
                <div class="info-ligne">
                    <span class="libelle">Ville</span>
                    <span class="valeur">Ouagadougou</span>
                </div>
                <div class="info-ligne">
                    <span class="libelle">Quartier</span>
                    <span class="valeur">Secteur 15</span>
                </div>
                <div class="info-ligne">
                    <span class="libelle">Pays</span>
                    <span class="valeur">Burkina Faso</span>
                </div>
            </div>

            <div class="carte-info">
                <h3 class="carte-info-titre">Contact</h3>
                <div class="info-ligne">
                    <span class="libelle">Téléphone</span>
                    <span class="valeur">+226 00 00 00 00</span>
                </div>
                <div class="info-ligne">
                    <span class="libelle">Email</span>
                    <span class="valeur">nemdo@gmail.com</span>
                </div>
            </div>

        </div>

    </div>
</section>

<?php require 'footer.php'; ?>
