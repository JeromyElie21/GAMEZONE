<?php
// mailer.php : fonction d'envoi d'email réutilisée partout
// (inscription au tournoi, inscription au site, mot de passe oublié)
//
// Si PHPMailer n'est pas installé, la fonction renvoie simplement false
// (pas d'erreur fatale) : le site continue de fonctionner sans email.
// Pour activer l'email : mettre le dossier PHPMailer/src dans gamezone
// et remplacer l'adresse Gmail + le mot de passe d'application ci-dessous.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function envoyerMail($destinataire, $sujet, $message)
{
    // PHPMailer absent : on n'envoie pas
    if (!file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')) {
        return false;
    }

    require_once __DIR__ . '/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/src/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ton.adresse@gmail.com';          // ton adresse Gmail
        $mail->Password   = 'ton_mot_de_passe_application';   // code de 16 lettres
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('ton.adresse@gmail.com', 'GameZone');
        $mail->addAddress($destinataire);

        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $message;

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
?>
