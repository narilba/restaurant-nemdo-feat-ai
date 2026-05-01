<?php
/* head.php */

if (!isset($titre)) {
    $titre = "Restaurant NEMDO";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titre; ?> — Restaurant NEMDO</title>

    <!-- police d'écriture -->
<style>
    @font-face {
        font-family: 'Playfair Display';
        src: url('polices/PlayfairDisplay-Regular.woff2') format('woff2');
        font-weight: 400; font-style: normal;
    }
    @font-face {
        font-family: 'Playfair Display';
        src: url('polices/PlayfairDisplay-Italic.woff2') format('woff2');
        font-weight: 400; font-style: italic;
    }
    @font-face {
        font-family: 'Playfair Display';
        src: url('polices/PlayfairDisplay-Bold.woff2') format('woff2');
        font-weight: 700; font-style: normal;
    }
    @font-face {
        font-family: 'Playfair Display';
        src: url('polices/PlayfairDisplay-Black.woff2') format('woff2');
        font-weight: 900; font-style: normal;
    }
    @font-face {
        font-family: 'Cormorant Garamond';
        src: url('polices/CormorantGaramond-Light.woff2') format('woff2');
        font-weight: 300; font-style: normal;
    }
    @font-face {
        font-family: 'Cormorant Garamond';
        src: url('polices/CormorantGaramond-Regular.woff2') format('woff2');
        font-weight: 400; font-style: normal;
    }
    @font-face {
        font-family: 'Cormorant Garamond';
        src: url('polices/CormorantGaramond-Medium.woff2') format('woff2');
        font-weight: 500; font-style: normal;
    }
</style>

    <!-- le css commun -->
    <link rel="stylesheet" href="style.css">

    <?php if (isset($style_page)): ?>
    <style><?php echo strip_tags($style_page); ?></style>
    <?php endif; ?>

</head>

<body>
