<?php
session_start();

// Page réservée à l'administrateur (connecté ET type 1)
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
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

// Liste des joueurs + nombre de tournois auxquels chacun est inscrit
$requete = "SELECT j.id, j.nom, j.prenom, j.email, j.type, COUNT(i.tournoi_id) AS nb_tournois
            FROM {$prefixe}joueur j
            LEFT JOIN {$prefixe}inscrire i ON i.joueur_id = j.id
            GROUP BY j.id, j.nom, j.prenom, j.email, j.type";
$resultat = mysqli_query($connexion, $requete);
echo "<table border=1><tr>
        <th>id</th>
        <th>nom</th>
        <th>prenom</th>
        <th>email</th>
        <th>type</th>
        <th>tournois</th> </tr>";

while ($donnees = mysqli_fetch_assoc($resultat)) {
    echo "<tr><td>" . $donnees['id'] . "</td>";
    echo "<td>" . htmlspecialchars($donnees['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($donnees['prenom']) . "</td>";
    echo "<td>" . htmlspecialchars($donnees['email']) . "</td>";
    echo "<td>" . ($donnees['type'] == 1 ? "admin" : "joueur") . "</td>";
    echo "<td>" . $donnees['nb_tournois'] . "</td></tr>";
}
echo "</table>";
?>

</body>
</html>
