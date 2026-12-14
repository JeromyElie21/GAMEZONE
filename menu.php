<?php
// Menu qui s'adapte selon l'utilisateur connecté
// (session_start() doit déjà avoir été appelé dans la page qui inclut ce fichier)
?>
<nav>
    <h2><a href="index.php">Index</a></h2>
    <h2><a href="tournois.php">Tournois</a></h2>

    <?php if (isset($_SESSION["id"])) { ?>

        <h2><a href="jeux.php">Liste des jeux</a></h2>
        <h2><a href="profil.php">Mon profil</a></h2>

        <?php if ($_SESSION["type"] == 1) { ?>
            <h2><a href="joueur.php">Liste des joueurs</a></h2>
            <h2><a href="tournoi_ajout.php">Créer un tournoi</a></h2>
            <h2><a href="ajouter_jeu.php">Ajouter un jeu</a></h2>
        <?php } ?>

        <p>Connecté : <?php echo htmlspecialchars($_SESSION["nom"]); ?></p>
        <h2><a href="deconnexion.php">Se déconnecter</a></h2>

    <?php } else { ?>

        <h2><a href="inscription.php">Créer un compte</a></h2>

    <?php } ?>
</nav>
