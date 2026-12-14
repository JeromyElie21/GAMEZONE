<?php
session_start();

// Page réservée à l'administrateur
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

// UPDATE : traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) $_POST["id"];
    $nom = $_POST["nom"];
    $date = $_POST["date"];
    $jeu_id = (int) $_POST["jeu_id"];

    $requete = "UPDATE {$prefixe}tournoi SET nom = ?, date = ?, jeu_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "ssii", $nom, $date, $jeu_id, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: tournois.php?msg=modifie");
    } else {
        header("Location: tournois.php?msg=erreur");
    }
    exit;
}

// Récupérer le tournoi à modifier
$id = (int) $_GET["id"];
$requete = "SELECT * FROM {$prefixe}tournoi WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$tournoi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$tournoi) {
    header("Location: tournois.php?msg=erreur");
    exit;
}

// Liste des jeux pour le menu déroulant
$jeux = mysqli_query($connexion, "SELECT id, nom FROM {$prefixe}jeu ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Modifier un tournoi</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>

<form method="POST" action="tournoi_modifier.php">
    <h2>Modifier le tournoi</h2>
    <input type="hidden" name="id" value="<?php echo $tournoi["id"]; ?>">
    <label>Nom :</label>
    <input required name="nom" maxlength="100" value="<?php echo htmlspecialchars($tournoi["nom"]); ?>">
    <br>
    <label>Date :</label>
    <input required type="date" name="date" value="<?php echo $tournoi["date"]; ?>">
    <br>
    <label>Jeu :</label>
    <select name="jeu_id" required>
        <?php
        while ($jeu = mysqli_fetch_assoc($jeux)) {
            $selected = ($jeu["id"] == $tournoi["jeu_id"]) ? " selected" : "";
            echo '<option value="' . $jeu["id"] . '"' . $selected . '>' . htmlspecialchars($jeu["nom"]) . '</option>';
        }
        ?>
    </select>
    <br>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="tournois.php">Retour aux tournois</a></p>

</body>
</html>
