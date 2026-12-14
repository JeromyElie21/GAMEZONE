<?php
session_start();

// Seul un joueur connecté peut s'inscrire
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
include("mailer.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$joueur_id = $_SESSION["id"];   // on prend l'id de la session, jamais celui du formulaire
$tournoi_id = (int) $_GET["tournoi_id"];

// Le tournoi doit exister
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

// Vérifier une double inscription (pour afficher un message clair)
$requete = "SELECT * FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "ii", $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
    header("Location: tournois.php?msg=deja");
    exit;
}

// Enregistrer l'inscription
$requete = "INSERT INTO {$prefixe}inscrire (joueur_id, tournoi_id) VALUES (?, ?)";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "ii", $joueur_id, $tournoi_id);

if (mysqli_stmt_execute($stmt)) {

    // Email de confirmation (si l'envoi d'email est configuré)
    $requete = "SELECT email, prenom FROM {$prefixe}joueur WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "i", $joueur_id);
    mysqli_stmt_execute($stmt);
    $joueur = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $message = "Bonjour " . htmlspecialchars($joueur["prenom"]) . ",<br><br>"
             . "Votre inscription au tournoi <b>" . htmlspecialchars($tournoi["nom"]) . "</b> ("
             . htmlspecialchars($tournoi["jeu"]) . ", le " . date("d/m/Y", strtotime($tournoi["date"]))
             . ") est confirmée.<br><br>L'équipe GameZone";
    envoyerMail($joueur["email"], "GameZone - Inscription au tournoi", $message);

    header("Location: tournois.php?msg=inscrit");
} else {
    header("Location: tournois.php?msg=erreur");
}
exit;
?>
