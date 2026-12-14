<?php
session_start();
include("_conf.php");
include("mailer.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Confirmation</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>
<?php
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$email = $_POST["email"];

// Les deux mots de passe doivent être identiques
if ($_POST["mdp"] != $_POST["mdp2"]) {
    echo "<p>Les deux mots de passe ne sont pas identiques.</p>";
    echo "<a href='inscription.php'>Recommencer</a>";
    exit;
}

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

// On vérifie que l'email n'est pas déjà utilisé
$requete = "SELECT id FROM {$prefixe}joueur WHERE email = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);

if (mysqli_fetch_assoc($resultat)) {
    echo "<p>Un compte existe déjà avec cet email.</p>";
    echo "<a href='index.php'>Se connecter</a>";
    exit;
}

// Mot de passe hashé, type 0 = joueur
$hash = password_hash($_POST["mdp"], PASSWORD_DEFAULT);

$requete = "INSERT INTO {$prefixe}joueur (nom, prenom, email, mdp, type) VALUES (?, ?, ?, ?, 0)";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "ssss", $nom, $prenom, $email, $hash);

if (mysqli_stmt_execute($stmt)) {

    echo "<p>Votre compte a bien été créé.</p>";

    // Email de confirmation (comme en mission 1)
    $sujet = "Bienvenue sur GameZone";
    $message = "Bonjour " . htmlspecialchars($prenom) . ",<br><br>"
             . "Votre compte GameZone a bien été créé.<br>"
             . "Vous pouvez maintenant vous connecter avec votre email.<br><br>"
             . "L'équipe GameZone";

    if (envoyerMail($email, $sujet, $message)) {
        echo "<p>Un email de confirmation vous a été envoyé.</p>";
    } else {
        echo "<p>Le compte est créé, mais l'email de confirmation n'a pas pu être envoyé.</p>";
    }

} else {
    echo "<p>Erreur lors de la création du compte.</p>";
}
?>
<a href="index.php">Se connecter</a>

</body>
</html>
