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
        $id=ajouter($_POST,$_FILES);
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
    <!-- Afficher les erreurs s'il y en a (une liste, par exemple) -->
    <?php
        if (!empty($erreurs)) {
            echo '<h2> Erreurs</h2>';
            foreach ($erreurs AS $err) {
                echo "<p>".$err."</p>";
            }
        }
    ?>

    <!-- Le formulaire :
        - un seul formulaire pour les deux types
        - valeurs saisies réaffichées
        - attention à l'attribut enctype pour l'envoi de fichier -->
    <form id="formD" action="ajouter.php" method="POST" enctype="multipart/form-data">

        <label for="ressourceType">Choisissez un type de ressource : </label>
        <select name="type" id="ressourceType">
            <option value="blank" disabled selected>Choisir un type de document</option>
            <option value="document">Document</option>
            <option value="favori">Favori</option>
        </select>

        <label for="name">Écrivez un titre :</label>
        <input type="text" name="titre" id="name" required/>

        <label for="name">Entrez des mots-clés :</label>
        <input type="text" id="mots-cles" name="mots-cles"/>

        <label for="name">Rédigez une description :</label>
        <textarea type="text" id="description" name="description"></textarea>

        <label for="file" id="fileL" style="display:none;">Selectionnez votre fichier :</label>
        <input type="file" name="fichier" id="file" accept=".pdf, .jpg, .jpeg, .png, .gif, .mp3, .mp4, .txt, .docx, .odt" style="display:none;"/>

        <label for="name" id="urlL" style="display:none;">Écrivez un lien :</label>
        <input type="url" id="url" name="url" style="display:none;"/>

        <input type="hidden" id="date" name="date" value="<?php echo date("Y-m-d"); ?>"/>

        <script type="text/javascript">

            let docType = document.getElementById('ressourceType');

            docType.addEventListener("change", (event)=> {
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

            });               
            
        </script>

        <input type="submit" value="Envoyer"/>

    </form>


    <!-- Script de bascule : afficher le champ fichier ou le champ URL selon le type
        (penser à l'état du formulaire au chargement de la page) -->
</body>
</html>