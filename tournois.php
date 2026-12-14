<?php
// Page PUBLIQUE : accessible même sans connexion
session_start();
include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$connecte = isset($_SESSION["id"]);
$admin = $connecte && $_SESSION["type"] == 1;

// Liste des tournois avec le nom du jeu (jointure)
$requete = "SELECT t.id, t.nom, t.date, j.nom AS jeu
            FROM {$prefixe}tournoi t
            INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
            ORDER BY t.date";
$resultat = mysqli_query($connexion, $requete);

// Tournois auxquels le joueur connecté est déjà inscrit
$mesTournois = [];
if ($connecte) {
    $requete = "SELECT tournoi_id FROM {$prefixe}inscrire WHERE joueur_id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($ligne = mysqli_fetch_assoc($res)) {
        $mesTournois[] = $ligne["tournoi_id"];
    }
}

// Messages après une action
$messages = [
    "inscrit"   => "Inscription au tournoi enregistrée.",
    "deja"      => "Vous êtes déjà inscrit à ce tournoi.",
    "erreur"    => "Une erreur est survenue.",
    "ajoute"    => "Tournoi créé.",
    "modifie"   => "Tournoi modifié.",
    "supprime"  => "Tournoi supprimé.",
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Tournois</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>Tournois</h1>

<?php
if (isset($_GET["msg"]) && isset($messages[$_GET["msg"]])) {
    echo "<p>" . $messages[$_GET["msg"]] . "</p>";
}

if (!$connecte) {
    echo "<p><a href='index.php'>Connectez-vous</a> pour vous inscrire à un tournoi.</p>";
}

if ($admin) {
    echo "<p><a href='tournoi_ajout.php'>+ Créer un tournoi</a></p>";
}

echo "<table border=1><tr>
        <th>Tournoi</th>
        <th>Jeu</th>
        <th>Date</th>";
if ($connecte) echo "<th>Inscription</th>";
if ($admin)    echo "<th>Administration</th>";
echo "</tr>";

while ($tournoi = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($tournoi["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($tournoi["jeu"]) . "</td>";
    echo "<td>" . date("d/m/Y", strtotime($tournoi["date"])) . "</td>";

    // Bouton d'inscription : seulement pour un utilisateur connecté
    if ($connecte) {
        if (in_array($tournoi["id"], $mesTournois)) {
            echo "<td>Inscrit ✓</td>";
        } else {
            echo "<td><a href='inscrire.php?tournoi_id=" . $tournoi["id"] . "'>S'inscrire</a></td>";
        }
    }

    // Liens d'administration : seulement pour un administrateur
    if ($admin) {
        echo "<td>";
        echo "<a href='inscrits.php?tournoi_id=" . $tournoi["id"] . "'>Inscrits</a> | ";
        echo "<a href='tournoi_modifier.php?id=" . $tournoi["id"] . "'>Modifier</a> | ";
        echo "<form method='POST' action='tournoi_supprimer.php' style='display:inline'
                    onsubmit=\"return confirm('Supprimer ce tournoi et ses inscriptions ?');\">
                <input type='hidden' name='id' value='" . $tournoi["id"] . "'>
                <button type='submit'>Supprimer</button>
              </form>";
        echo "</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>

</body>
</html>
