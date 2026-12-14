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

// CREATE : traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $date = $_POST["date"];
    $jeu_id = (int) $_POST["jeu_id"];

    $requete = "INSERT INTO {$prefixe}tournoi (nom, date, jeu_id) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "ssi", $nom, $date, $jeu_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: tournois.php?msg=ajoute");
    } else {
        header("Location: tournois.php?msg=erreur");
    }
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
    <title>Créer un tournoi</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>

<form method="POST" action="tournoi_ajout.php">
    <h2>Créer un tournoi</h2>
    <label>Nom :</label>
    <input required name="nom" maxlength="100">
    <br>
    <label>Date :</label>
    <input required type="date" name="date">
    <br>
    <label>Jeu :</label>
    <select name="jeu_id" required>
        <?php
        while ($jeu = mysqli_fetch_assoc($jeux)) {
            echo '<option value="' . $jeu["id"] . '">' . htmlspecialchars($jeu["nom"]) . '</option>';
        }
        ?>
    </select>
    <br>
    <button type="submit">Créer</button>
</form>
<p><a href="tournois.php">Retour aux tournois</a></p>

</body>
</html>
