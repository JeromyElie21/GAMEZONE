<?php
session_start();

// Réservé à un utilisateur connecté
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$idJoueur = $_SESSION["id"];               // le joueur vient de la session
$tournoi_id = (int) $_POST["tournoi_id"];  // seul le tournoi vient du formulaire

// La condition sur joueur_id garantit qu'on ne supprime QUE l'inscription du joueur connecté
$requete = "DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "ii", $idJoueur, $tournoi_id);
mysqli_stmt_execute($stmt);

header("Location: profil.php?msg=desinscrit");
exit;
?>
