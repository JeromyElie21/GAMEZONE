<?php
session_start();

// Page protégée : il faut être connecté
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}
?>
<html>
<head>
 <link rel="stylesheet" href="style.css">
</head>

<body>
<?php include("menu.php"); ?>
<?php
include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

if (isset($_GET["msg"]) && $_GET["msg"] == "ajoute") {
    echo "<p>Le jeu a bien été ajouté.</p>";
}

// Lien d'ajout visible seulement pour l'administrateur
if ($_SESSION["type"] == 1) {
    echo "<p><a href='ajouter_jeu.php'>+ Ajouter un jeu</a></p>";
}

//REQUETE SELECT
$requete = "Select * from {$prefixe}jeu";
$resultat = mysqli_query($connexion, $requete);
echo "<table border=1><tr>
        <th>id</th>
        <th>nom</th>
        <th>description</th>
        <th>logo</th>
        </tr>";

while ($donnees = mysqli_fetch_assoc($resultat)) {
    echo "<tr><td>" . $donnees['id'] . "</td>";
    echo "<td>" . htmlspecialchars($donnees['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($donnees['description']) . "</td>";
    echo "<td><img src='images/jeux/" . htmlspecialchars($donnees['logo']) . "' style='width:60px; height:auto;' alt='Logo de " . htmlspecialchars($donnees['nom']) . "'></td>";
    echo "</tr>";
}
echo "</table>";
?>

</body>
</html>
