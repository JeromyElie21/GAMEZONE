<?php
session_start();
include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$token = $_POST["token"];

// On revérifie le token côté serveur (on ne fait pas confiance au formulaire)
$requete = "SELECT * FROM {$prefixe}reset_password
            WHERE token = ? AND utilise = 0 AND expiration > NOW()";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$reset = mysqli_fetch_assoc($resultat);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Nouveau mot de passe</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>
<?php
if (!$reset) {

    echo "<p>Ce lien est invalide, expiré ou a déjà été utilisé.</p>";
    echo "<a href='mdp_oublie.php'>Faire une nouvelle demande</a>";

} elseif ($_POST["mdp"] != $_POST["mdp2"]) {

    echo "<p>Les deux mots de passe ne sont pas identiques.</p>";
    echo "<a href='reinitialisation.php?token=" . urlencode($token) . "'>Recommencer</a>";

} else {

    // Nouveau mot de passe hashé
    $hash = password_hash($_POST["mdp"], PASSWORD_DEFAULT);
    $requete = "UPDATE {$prefixe}joueur SET mdp = ? WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "si", $hash, $reset["joueur_id"]);
    mysqli_stmt_execute($stmt);

    // On invalide le token : il ne pourra plus servir
    $requete = "UPDATE {$prefixe}reset_password SET utilise = 1 WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "i", $reset["id"]);
    mysqli_stmt_execute($stmt);

    echo "<p>Votre mot de passe a bien été modifié.</p>";
    echo "<a href='index.php'>Se connecter</a>";
}
?>

</body>
</html>
