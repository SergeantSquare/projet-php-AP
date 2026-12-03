<?php
include("includes/fonctions.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>HTML - TP3</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<h1>Mediabox</h1>

<a href="ajouter.php" id="ajouter">
    <button type="button">Ajouter une ressource</button>
</a>

<div id="affichageRes">

<?php

$ressources=lire();

foreach($ressources AS $res){
    echo '<article>';
        
        echo '<h2> <img class="logo" src="img/logo-'.$res['type'].'.svg">'.$res['titre'].'</h1>';
        echo '<p><strong>Description </strong>: '.$res['description'].'</p>';
        echo '<p><strong>Mots-clés : </strong>'.$res['mots-cles'].'</p>';
        echo '<p><strong>Date : </strong>'.$res['date'].'</p>';
        $chemin = $res['type'] == 'document' ? 'uploads/'.$res['fichier'] : $res['url'];
        echo '<a href="'.$chemin.'" target="_blank" rel="noopener noreferrer">Voir</a>';
        echo '<a href="modifier.php?id='.$res['id'].'">Modifier</a>';
        echo '<a href="supprimer.php?id='.$res['id'].'">Supprimer</a>';

    echo '</article>';
}

echo '</div>';

?>
</body>
</html>