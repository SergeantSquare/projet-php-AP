<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['supprimer'])) {
        supprimer($_GET['id']);
        header("Location: index.php");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
    
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mediabox</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<h1>Mediabox</h1>

<div id="affichageRes">
<article>

<?php
    $ressources=lire();
    $id = $_GET['id'];
    print_r($id);

    $res = getDocumentById($id);
    print_r($res);

    echo '<h2> <img class="logo" src="img/logo-'.$res['type'].'.svg">'.$res['titre'].'</h2>';

?>

<form id="suppresion" action="supprimer.php?id=<?php echo $id; ?>" method="POST">

        <input type="submit" name="annuler" value="annuler"/>

        <input type="submit" name="supprimer" value="supprimer"/>

</form>

</article>
</div>

</body>
</html>