<?php
$to = "test@example.com";
$subject = "Test Mail";
$message = "Ça fonctionne !";
$headers = "From: no-reply@example.com\r\n";

if(mail($to, $subject, $message, $headers)){
    echo "Mail envoyé avec succès !";
} else {
    echo "Échec de l'envoi";
}
