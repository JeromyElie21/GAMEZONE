<?php
session_start();

// Page réservée à un utilisateur connecté
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

// L'identité vient TOUJOURS de la session, jamais de l'URL ou du formulaire
$idJoueur = $_SESSION["id"];

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);

$message = "";

// ---------- Modification des informations ----------
if (isset($_POST["action"]) && $_POST["action"] == "infos") {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);

    // L'email ne doit pas déjà appartenir à un autre joueur
    $requete = "SELECT id FROM {$prefixe}joueur WHERE email = ? AND id <> ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "si", $email, $idJoueur);
    mysqli_stmt_execute($stmt);

    if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        $message = "Cet email est déjà utilisé par un autre compte.";
    } else {
        $requete = "UPDATE {$prefixe}joueur SET nom = ?, prenom = ?, email = ? WHERE id = ?";
        $stmt = mysqli_prepare($connexion, $requete);
        mysqli_stmt_bind_param($stmt, "sssi", $nom, $prenom, $email, $idJoueur);
        mysqli_stmt_execute($stmt);

        $_SESSION["nom"] = $nom;   // le menu affiche le nouveau nom
        $message = "Vos informations ont été enregistrées.";
    }
}

// ---------- Modification du mot de passe ----------
if (isset($_POST["action"]) && $_POST["action"] == "mdp") {

    // On vérifie l'ancien mot de passe avant d'accepter le changement
    $requete = "SELECT mdp FROM {$prefixe}joueur WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, "i", $idJoueur);
    mysqli_stmt_execute($stmt);
    $compte = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!password_verify($_POST["ancien_mdp"], $compte["mdp"])) {
        $message = "Mot de passe actuel incorrect.";
    } elseif ($_POST["nouveau_mdp"] != $_POST["nouveau_mdp2"]) {
        $message = "Les deux nouveaux mots de passe ne sont pas identiques.";
    } else {
        $hash = password_hash($_POST["nouveau_mdp"], PASSWORD_DEFAULT);
        $requete = "UPDATE {$prefixe}joueur SET mdp = ? WHERE id = ?";
        $stmt = mysqli_prepare($connexion, $requete);
        mysqli_stmt_bind_param($stmt, "si", $hash, $idJoueur);
        mysqli_stmt_execute($stmt);
        $message = "Votre mot de passe a été modifié.";
    }
}

if (isset($_GET["msg"]) && $_GET["msg"] == "desinscrit") {
    $message = "Vous êtes désinscrit du tournoi.";
}

// ---------- Informations du joueur connecté ----------
$requete = "SELECT id, nom, prenom, email FROM {$prefixe}joueur WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $idJoueur);
mysqli_stmt_execute($stmt);
$joueur = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// ---------- Mes tournois (jointures inscrire / tournoi / jeu) ----------
$requete = "SELECT t.id, t.nom, t.date, j.nom AS jeu
            FROM {$prefixe}inscrire i
            INNER JOIN {$prefixe}tournoi t ON i.tournoi_id = t.id
            INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
            WHERE i.joueur_id = ?
            ORDER BY t.date";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, "i", $idJoueur);
mysqli_stmt_execute($stmt);
$tournois = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Mon profil</title>
</head>

<body>
<?php include("menu.php"); ?>
<h1>Mon profil</h1>

<?php if ($message != "") echo "<p>" . htmlspecialchars($message) . "</p>"; ?>

<!-- Mes informations -->
<form method="POST" action="profil.php">
    <h2>Mes informations</h2>
    <input type="hidden" name="action" value="infos">
    <label>Nom :</label>
    <input required name="nom" value="<?php echo htmlspecialchars($joueur["nom"]); ?>">
    <br>
    <label>Prenom :</label>
    <input required name="prenom" value="<?php echo htmlspecialchars($joueur["prenom"]); ?>">
    <br>
    <label>Email :</label>
    <input required type="email" name="email" value="<?php echo htmlspecialchars($joueur["email"]); ?>">
    <br>
    <button type="submit">Enregistrer</button>
</form>

<!-- Changer le mot de passe -->
<form method="POST" action="profil.php">
    <h2>Changer mon mot de passe</h2>
    <input type="hidden" name="action" value="mdp">
    <label>Mot de passe actuel :</label>
    <input required type="password" name="ancien_mdp">
    <br>
    <label>Nouveau mot de passe :</label>
    <input required type="password" name="nouveau_mdp" minlength="8">
    <br>
    <label>Confirmer :</label>
    <input required type="password" name="nouveau_mdp2" minlength="8">
    <br>
    <button type="submit">Changer le mot de passe</button>
</form>

<!-- Mes tournois -->
<h2>Mes tournois</h2>
<?php
if (mysqli_num_rows($tournois) == 0) {
    echo "<p>Vous n'êtes inscrit à aucun tournoi. <a href='tournois.php'>Voir les tournois</a></p>";
} else {
    echo "<table border=1><tr><th>Tournoi</th><th>Jeu</th><th>Date</th><th>Action</th></tr>";
    while ($tournoi = mysqli_fetch_assoc($tournois)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($tournoi["nom"]) . "</td>";
        echo "<td>" . htmlspecialchars($tournoi["jeu"]) . "</td>";
        echo "<td>" . date("d/m/Y", strtotime($tournoi["date"])) . "</td>";
        echo "<td>
                <form method='POST' action='desinscription.php'
                      onsubmit=\"return confirm('Se désinscrire de ce tournoi ?');\">
                    <input type='hidden' name='tournoi_id' value='" . (int) $tournoi["id"] . "'>
                    <button type='submit'>Se désinscrire</button>
                </form>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>

</body>
</html>
