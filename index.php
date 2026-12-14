<?php
session_start();
include("_conf.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone</title>
</head>

<body>
    <?php include("menu.php"); ?>

    <h1>GAMEZONE</h1>

    <?php
    // Message d'erreur si la connexion a échoué
    if (isset($_GET["erreur"])) {
        echo "<p>Email ou mot de passe incorrect.</p>";
    }
    ?>

    <?php if (!isset($_SESSION["id"])) { ?>

        <!-- FORMULAIRE DE CONNEXION -->
        <form method="POST" action="traitement_connexion.php">
            <h2>Connexion</h2>
            <label>Email :</label>
            <input type="email" name="email" required>
            <br>
            <label>Mot de passe :</label>
            <input type="password" name="mdp" required>
            <br>
            <button type="submit">Se connecter</button>
            <br>
            <a href="mdp_oublie.php">Mot de passe oublié ?</a>
            <br>
            <a href="inscription.php">Pas encore de compte ? S'inscrire</a>
        </form>

    <?php } else { ?>

        <p>Bienvenue <?php echo htmlspecialchars($_SESSION["nom"]); ?> !</p>

    <?php } ?>

    <!-- L'inscription au tournoi se fait maintenant depuis la liste des tournois -->
    <p><a href="tournois.php">Voir les tournois et s'inscrire</a></p>

</body>
</html>
