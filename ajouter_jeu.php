<?php
session_start();

// Page réservée à l'administrateur (vérification côté serveur)
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST["nom"]);
    $description = trim($_POST["description"]);

    // 1) Le fichier est-il bien arrivé ?
    if (!isset($_FILES["logo"]) || $_FILES["logo"]["error"] !== UPLOAD_ERR_OK) {
        $erreur = "Erreur lors de l'envoi du fichier (fichier manquant ou trop gros).";
    }
    // 2) Taille maximum : 2 Mo
    elseif ($_FILES["logo"]["size"] > 2 * 1024 * 1024) {
        $erreur = "Image trop volumineuse (2 Mo maximum).";
    }
    else {
        // 3) Type RÉEL du fichier (on ne fait pas confiance à l'extension)
        if (function_exists("finfo_open")) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $type = finfo_file($finfo, $_FILES["logo"]["tmp_name"]);
            finfo_close($finfo);
        } else {
            $infos = getimagesize($_FILES["logo"]["tmp_name"]);
            $type = $infos ? $infos["mime"] : "";
        }

        $typesAutorises = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp"
        ];

        if (!isset($typesAutorises[$type])) {
            $erreur = "Format d'image non autorisé (JPG, PNG ou WEBP uniquement).";
        }
        // 4) Vérification supplémentaire : le fichier doit être lisible comme une image
        elseif (getimagesize($_FILES["logo"]["tmp_name"]) === false) {
            $erreur = "Le fichier n'est pas une image valide.";
        }
        else {
            // 5) Nom de fichier généré par le serveur (jamais celui de l'utilisateur)
            $nomFichier = uniqid("jeu_", true) . "." . $typesAutorises[$type];
            $dossier = "images/jeux/";

            // 6) Déplacement du fichier dans images/jeux/
            if (!move_uploaded_file($_FILES["logo"]["tmp_name"], $dossier . $nomFichier)) {
                $erreur = "Impossible d'enregistrer l'image sur le serveur.";
            } else {
                // 7) Enregistrement du jeu en base (requête préparée)
                // Le champ logo contient le nom du fichier, comme pour les jeux existants :
                // jeux.php ajoute "images/jeux/" devant pour l'afficher.
                $connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);
                $requete = "INSERT INTO {$prefixe}jeu (nom, description, logo) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($connexion, $requete);
                mysqli_stmt_bind_param($stmt, "sss", $nom, $description, $nomFichier);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: jeux.php?msg=ajoute");
                    exit;
                } else {
                    // Si l'INSERT échoue, on supprime l'image pour ne pas laisser de fichier orphelin
                    unlink($dossier . $nomFichier);
                    $erreur = "Erreur lors de l'enregistrement du jeu.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Ajouter un jeu</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>

<?php if ($erreur != "") echo "<p>" . htmlspecialchars($erreur) . "</p>"; ?>

<!-- enctype obligatoire pour envoyer un fichier -->
<form action="ajouter_jeu.php" method="POST" enctype="multipart/form-data">
    <h2>Ajouter un jeu</h2>
    <label>Nom du jeu :</label>
    <input type="text" name="nom" required maxlength="50">
    <br>
    <label>Description :</label>
    <textarea name="description"></textarea>
    <br>
    <label>Logo (JPG, PNG ou WEBP, 2 Mo max) :</label>
    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" required>
    <br>
    <button type="submit">Ajouter le jeu</button>
</form>
<p><a href="jeux.php">Retour à la liste des jeux</a></p>

</body>
</html>
