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

$tournoi_id = (int) $_GET["tournoi_id"];

// Infos du tournoi
$requete = "SELECT t.nom, t.date, j.nom AS jeu
            FROM {$prefixe}tournoi t
            INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
            WHERE t.id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $tournoi_id);
mysqli_stmt_execute($stmt);
$tournoi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$tournoi) {
    header("Location: tournois.php?msg=erreur");
    exit;
}

// Joueurs inscrits à ce tournoi (jointure inscrire / joueur)
$requete = "SELECT j.id, j.nom, j.prenom, j.email
            FROM {$prefixe}inscrire i
            INNER JOIN {$prefixe}joueur j ON i.joueur_id = j.id
            WHERE i.tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $tournoi_id);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Inscrits</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>Inscrits : <?php echo htmlspecialchars($tournoi["nom"]); ?></h1>
<p><?php echo htmlspecialchars($tournoi["jeu"]) . " - " . date("d/m/Y", strtotime($tournoi["date"])); ?></p>

<?php
if (isset($_GET["msg"]) && $_GET["msg"] == "supprime") {
    echo "<p>Inscription supprimée.</p>";
}

if (mysqli_num_rows($resultat) == 0) {
    echo "<p>Aucun joueur inscrit à ce tournoi.</p>";
} else {
    echo "<table border=1><tr>
            <th>id</th><th>nom</th><th>prenom</th><th>email</th><th>Action</th></tr>";

    while ($joueur = mysqli_fetch_assoc($resultat)) {
        echo "<tr><td>" . $joueur["id"] . "</td>";
        echo "<td>" . htmlspecialchars($joueur["nom"]) . "</td>";
        echo "<td>" . htmlspecialchars($joueur["prenom"]) . "</td>";
        echo "<td>" . htmlspecialchars($joueur["email"]) . "</td>";
        echo "<td>
                <form method='POST' action='inscription_supprimer.php'
                      onsubmit=\"return confirm('Supprimer cette inscription ?');\">
                    <input type='hidden' name='joueur_id' value='" . $joueur["id"] . "'>
                    <input type='hidden' name='tournoi_id' value='" . $tournoi_id . "'>
                    <button type='submit'>Supprimer l'inscription</button>
                </form>
              </td></tr>";
    }
    echo "</table>";
}
?>
<p><a href="tournois.php">Retour aux tournois</a></p>

</body>
</html>
