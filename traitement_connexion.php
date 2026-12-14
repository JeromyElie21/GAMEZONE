<?php
session_start();
include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

// On cherche le compte à partir de l'email
$requete = "SELECT * FROM {$prefixe}joueur WHERE email = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "s", $_POST["email"]);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$joueur = mysqli_fetch_assoc($resultat);

// On vérifie le mot de passe tapé avec le hash enregistré
if ($joueur && password_verify($_POST["mdp"], $joueur["mdp"])) {

    // Connexion réussie : on crée la session
    session_regenerate_id(true);
    $_SESSION["id"] = $joueur["id"];
    $_SESSION["type"] = $joueur["type"];
    $_SESSION["nom"] = $joueur["nom"];

    header("Location: index.php");
    exit;

} else {

    // Email ou mot de passe incorrect
    header("Location: index.php?erreur=1");
    exit;
}
?>