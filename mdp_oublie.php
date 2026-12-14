<?php
session_start();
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

    <form action="traitement_mdp_oublie.php" method="POST">
        <h2>Mot de passe oublié</h2>
        <p>Entrez votre email : vous recevrez un lien pour choisir un nouveau mot de passe.</p>
        <label>Email :</label>
        <input required type="email" name="email">
        <br>
        <button type="submit">Envoyer le lien</button>
    </form>

</body>
</html>
