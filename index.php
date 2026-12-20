<?php
include("includes/fonctions.php");

$motsCles = isset($_POST['mots']) ? trim($_POST['mots']) : '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mes cours en BTS</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<h1>Mes cours en BTS</h1>

<a href="ajouter.php" id="ajouter">
    <button type="button" id="bAjouter">Ajouter une ressource</button>
</a>

<form method="POST" action="index.php" id="filtre-mots-cles">
    <label for="mots">Filtrer par mots-clés :</label>
    <input type="text" id="mots" name="mots" value="<?= htmlspecialchars($motsCles, ENT_QUOTES, 'UTF-8') ?>"
    placeholder="Ex. : php, tutoriel, pdf...">
    <button type="submit" id="filtrer">Filtrer</button>
    <?php if ($motsCles !== '') : ?>
        <a href="index.php">Réinitialiser</a>
    <?php endif; ?>
</form>

<div id="affichageRes">

<?php

$ressources = lire($motsCles);

if (empty($ressources)) {
    if ($motsCles !== '') {
        echo '<p class="aucun-resultat">Aucune ressource ne correspond aux mots-clés « ' . htmlspecialchars($motsCles, ENT_QUOTES, 'UTF-8') . ' ».</p>';
    } else {
        echo '<p class="aucun-resultat">Aucune ressource disponible pour le moment.</p>';
    }
} else {
    foreach ($ressources as $res) {
        echo '<article>';
            echo '<h2> <img class="logo" src="img/logo-'.$res['type'].'.svg">'.$res['titre'].'</h2>';
            echo '<p><strong>Description </strong>: '.$res['description'].'</p>';
            echo '<p><strong>Mots-clés : </strong>'.$res['mots-cles'].'</p>';
            echo '<p><strong>Date : </strong>'.$res['date'].'</p>';
            $chemin = $res['type'] == 'document' ? 'uploads/'.$res['fichier'] : $res['url'];
            echo '<div class="VMS">'; //Voir, Modifier, Supprimer
            echo '<a href="'.$chemin.'" target="_blank" rel="noopener noreferrer">Voir</a>';
            echo '<a href="modifier.php?id='.$res['id'].'">Modifier</a>';
            echo '<a href="supprimer.php?id='.$res['id'].'">Supprimer</a>';
            echo '</div>';
        echo '</article>';
    }
}


echo '</div>';

?>

<footer class="footer">
    <span>&copy; <?= date('Y') ?> @Mediabox</span>
    <nav>
    <a href="mentions-legales.php">Mentions légales</a>
    <a href="contact.php">Contact</a>
    </nav>
</footer>


</body>
</html>