<?php
session_start();
include("_conf.php");

// on se connecte à MySQL
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$token = isset($_GET["token"]) ? $_GET["token"] : "";

// Le token doit exister, ne pas être utilisé et ne pas être expiré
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

<?php if ($reset) { ?>

    <form action="traitement_reinitialisation.php" method="POST">
        <h2>Choisir un nouveau mot de passe</h2>
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <label>Nouveau mot de passe :</label>
        <input required type="password" name="mdp" minlength="8">
        <br>
        <label>Confirmer :</label>
        <input required type="password" name="mdp2" minlength="8">
        <br>
        <button type="submit">Enregistrer</button>
    </form>

<?php } else { ?>

    <p>Ce lien est invalide, expiré ou a déjà été utilisé.</p>
    <a href="mdp_oublie.php">Faire une nouvelle demande</a>

<?php } ?>

</body>
</html>
