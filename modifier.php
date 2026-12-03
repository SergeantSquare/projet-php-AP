<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    print_r($_POST);
    print_r($_FILES);
    print_r(ext($_FILES['fichier']));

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

    if ($type == "document" && empty($_FILES)){
         $erreurs[] = "Un document doit être envoyé";
    } elseif ($type == "document" && !empty($_FILES)) {
        $ext = array("pdf", "jpg", "jpeg", "png", "gif", "mp3", "mp4", "txt", "docx", "odt");
        if(!in_array(ext($_FILES['fichier']), $ext)){
            $erreurs[] = "L'extension du document est invalide.";
        }
        
    }




    // 4. S'il n'y a aucune erreur :
    //    - téléverser le fichier (si document)
    //    - enregistrer la ressource
    //    - rediriger vers la liste
    //    Sinon : on continue, la page se réaffiche avec les erreurs.
    if (empty($erreurs)) {
        $id=ajouter($_POST);
        move_uploaded_file($_FILES['fichier']['tmp_name'], "uploads/document_".$id.".".ext($_FILES['fichier']));
        //header("Location: index.php");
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

    <form id="formD" action="ajouter.php" method="POST" enctype="multipart/form-data">

        <label for="ressourceType">Choisissez un type de ressource : </label>
        <select name="type" id="ressourceType">
            <?php
            if ($res['type'] == 'document'){
                echo "<option value=".$res['type']." disabled selected>Document</option>";
            } else {
                echo "<option value=".$res['type']." disabled selected>Favori</option>";
            }
            ?>
        </select>

        <label for="name">Écrivez un titre :</label>
        <input type="text" name="titre" id="name" value="<?php echo $res['titre']; ?>" required/>

        <label for="name">Entrez des mots-clés :</label>
        <input type="text" id="mots-cles" name="mots-cles" value="<?php echo $res['mots-cles']; ?>"/>

        <label for="name">Rédigez une description :</label>
        <textarea id="description" name="description" ><?php echo $res['description']; ?></textarea>

        <label for="file" id="fileL" style="display:none;">Selectionnez votre fichier :</label>
        <input type="file" name="fichier" id="file" accept=".pdf, .jpg, .jpeg, .png, .gif, .mp3, .mp4, .txt, .docx, .odt" style="display:none;" value="<?php echo $res['fichier']; ?>"/>

        <label for="name" id="urlL" style="display:none;">Écrivez un lien :</label>
        <input type="url" id="url" name="url" style="display:none;"/>

        <script type="text/javascript">

            let docType = document.getElementById('ressourceType');

            let doctypeValue = docType.value;
                
                if (doctypeValue == "document") {
                    document.getElementById("file").style.display="block";
                    document.getElementById("fileL").style.display="block";
                    document.getElementById("url").style.display="none";
                    document.getElementById("urlL").style.display="none";
                } else {
                    document.getElementById("file").style.display="none";
                    document.getElementById("fileL").style.display="none";
                    document.getElementById("url").style.display="block";
                    document.getElementById("urlL").style.display="block";
                }               
            
        </script>

        <input type="submit" value="Envoyer"/>

    </form>

</body>
</html>