<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //print_r($_POST);
    //print_r($_FILES);
    //print_r(ext($_FILES['fichier']));

    // 2. Récupérer les saisies du formulaire
    //    (pour pouvoir les réafficher en cas d'erreur)
    $type        = $_POST["type"] ?? "";
    $titre       = trim($_POST["titre"] ?? "");
    $motsCles    = trim($_POST["mots-cles"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $url         = trim($_POST["url"] ?? "");

    // 3. Vérifier les saisies
    //    - champs obligatoires selon le type de ressource
    //    - extension du fichier (si document)
    //    Chaque problème ajoute un message au tableau des erreurs.
    if ($type != "document" && $type != "favori") {
        $erreurs[] = "Le type de ressource est invalide.";
    }

    if (empty($titre)){
        $erreurs[] = "Le titre ne peut pas être vide.";
    }

    if ($type == "document" && isset($_FILES) && $_FILES['fichier']['name']) {
        $ext = array("pdf", "jpg", "jpeg", "png", "gif", "mp3", "mp4", "txt", "docx", "odt");
        if(!in_array(ext($_FILES['fichier']), $ext)){
            $erreurs[] = "L'extension du document est invalide.";
        }
        
    }

    var_dump($erreurs);
    var_dump($_FILES);
    // 4. S'il n'y a aucune erreur :
    //    - téléverser le fichier (si document)
    //    - enregistrer la ressource
    //    - rediriger vers la liste
    //    Sinon : on continue, la page se réaffiche avec les erreurs.
    if (empty($erreurs)) {
        echo "test";
        modifier($_GET['id'],$_POST);
        $id = $_GET['id'];
        move_uploaded_file($_FILES['fichier']['tmp_name'], "uploads/document_".$id.".".ext($_FILES['fichier']));
        header("Location: index.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter une resssource</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

    <?php  
    
    $id = $_GET['id'];
    print_r($id);

    $res = getDocumentById($id);
    print_r($res);


    ?>

    <form id="formD" action="modifier.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">

        <input type="hidden" id="type" name="type" value="<?php echo $res['type'] ?>"/>

        <label for="name">Écrivez un titre :</label>
        <input type="text" name="titre" id="name" value="<?php echo $res['titre']; ?>" required/>

        <label for="name">Entrez des mots-clés :</label>
        <input type="text" id="mots-cles" name="mots-cles" value="<?php echo $res['mots-cles']; ?>"/>

        <label for="name">Rédigez une description :</label>
        <textarea id="description" name="description" ><?php echo $res['description']; ?></textarea>

        <?php
        if ($res['type'] == "document") {
            echo "<label for='file'>Selectionnez votre fichier :</label>";
            echo "<input type='file' name='fichier' accept='.pdf, .jpg, .jpeg, .png, .gif, .mp3, .mp4, .txt, .docx, .odt' value='". $res['fichier'] ."' />";
        } else { 
            echo "<label for='name'>Écrivez un lien :</label>";
            echo "<input type='url' name='url'/>";
        }
        ?>
        <input type="submit" value="Envoyer"/>

    </form>

</body>
</html>