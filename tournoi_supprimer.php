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

$tournoi_id = (int) $_POST["id"];

// 1) D'abord supprimer les inscriptions du tournoi (sinon la clé étrangère bloque)
$requete = "DELETE FROM {$prefixe}inscrire WHERE tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $tournoi_id);
mysqli_stmt_execute($stmt);

// 2) Puis supprimer le tournoi
$requete = "DELETE FROM {$prefixe}tournoi WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $tournoi_id);
mysqli_stmt_execute($stmt);

header("Location: tournois.php?msg=supprime");
exit;
?>
