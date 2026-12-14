<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Inscription au site</title>
</head>

<body>
    <?php include("menu.php"); ?>

    <h1>GAMEZONE</h1>

    <form action="confirmation.php" method="POST">
        <h2>Créer un compte</h2>
        <label>Nom :</label>
        <input required name="nom">
        <br>
        <label>Prenom :</label>
        <input required name="prenom">
        <br>
        <label>Email :</label>
        <input required type="email" name="email">
        <br>
        <label>Mot de passe :</label>
        <input required type="password" name="mdp" minlength="8">
        <br>
        <label>Confirmer le mot de passe :</label>
        <input required type="password" name="mdp2" minlength="8">
        <br>
        <input type="submit" value="CRÉER MON COMPTE">
    </form>

</body>
</html>
