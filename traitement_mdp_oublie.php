<?php
session_start();

// MODE TEST : si l'email ne part pas, le lien est affiché à l'écran
// ⚠️ mettre false si l'envoi d'email fonctionne
$modeTest = true;
$lienTest = "";

include("_conf.php");
include("mailer.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

// On cherche le compte à partir de l'email
$requete = "SELECT * FROM {$prefixe}joueur WHERE email = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "s", $_POST["email"]);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$joueur = mysqli_fetch_assoc($resultat);

if ($joueur) {

    // Token aléatoire et imprévisible
    $token = bin2hex(random_bytes(32));

    // Enregistrement du token, valable 30 minutes
    // (la date est calculée par MySQL avec NOW() pour être cohérente avec la vérification)
    $requete = "INSERT INTO {$prefixe}reset_password (joueur_id, token, expiration, utilise)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE), 0)";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "is", $joueur["id"], $token);
    mysqli_stmt_execute($stmt);

    // Lien de réinitialisation (adapter si ton dossier n'est pas "gamezone")
    $lien = "http://localhost/gamezone/reinitialisation.php?token=" . urlencode($token);

    $sujet = "GameZone - Réinitialisation du mot de passe";
    $message = "Bonjour " . htmlspecialchars($joueur["prenom"]) . ",<br><br>"
             . "Pour choisir un nouveau mot de passe, cliquez sur ce lien :<br>"
             . "<a href='$lien'>$lien</a><br><br>"
             . "Ce lien est valable 30 minutes et ne peut servir qu'une fois.<br>"
             . "Si vous n'avez rien demandé, ignorez cet email.";

    $envoye = envoyerMail($joueur["email"], $sujet, $message);
    if (!$envoye && $modeTest) {
        $lienTest = $lien;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>GAMEZONE</h1>

<!-- Même message dans tous les cas : on ne révèle pas si l'email existe -->
<p>Si un compte existe avec cet email, un lien de réinitialisation vient d'être envoyé.</p>

<?php if ($lienTest != "") { ?>
    <p>[MODE TEST - email non envoyé] <a href="<?php echo $lienTest; ?>">Lien de réinitialisation</a></p>
<?php } ?>
<a href="index.php">Retour à l'accueil</a>

</body>
</html>
