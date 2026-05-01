<?php
/* barre-nav.php : barre de navigation commune */

if (!isset($page_active)) {
    $page_active = "";
}

/* petite fonction pour ajouter la classe actif au bon lien */
function lien_actif($nom, $page_active) {
    if ($nom === $page_active) {
        return 'class="actif"';
    }
    return '';
}
?>

<!-- la barre de navigation en haut -->
<nav class="barre-nav">

    <div class="logo">NEMDO <span>Restaurant</span></div>

    <ul class="liste-nav">

        <li><a href="accueil.php" <?php echo lien_actif('accueil', $page_active); ?>>Accueil</a></li>

        <!-- menu avec sous menu -->
        <li class="a-sous-menu">
            <a href="plats.php" <?php echo lien_actif('menu', $page_active); ?>>Menu ▾</a>
            <ul class="sous-menu">
                <li><a href="aperitif.php">Apéritif</a></li>
                <li><a href="plats.php">Plats</a></li>
                <li><a href="boissons.php">Boissons</a></li>
                <li><a href="desserts.php">Desserts</a></li>
            </ul>
        </li>

        <li><a href="apropos.php">À propos</a></li>
        <li><a href="reservation.php" class="btn-reservation ">Réservation</a></li>

    </ul>

</nav>

