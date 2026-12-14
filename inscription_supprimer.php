<?php
session_start();

// Action réservée à l'administrateur
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$joueur_id = (int) $_POST["joueur_id"];
$tournoi_id = (int) $_POST["tournoi_id"];

// Supprimer la ligne de la table d'association
$requete = "DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "ii", $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);

header("Location: inscrits.php?tournoi_id=" . $tournoi_id . "&msg=supprime");
exit;
?>
