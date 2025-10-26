<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['inquiry']);
    $message = htmlspecialchars($_POST['message']);

    $to = "naimyebararuiz@gmail.com"; 
    $email_subject = "Nuevo mensaje de: $name ($subject)";
    $email_body = "Nombre: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Asunto: $subject\n";
    $email_body .= "Mensaje:\n$message\n";

    $headers = "From: info@tusitio.com";


    if(mail($to, $email_subject, $email_body, $headers)) {
        echo "Mensaje enviado correctamente.";
    } else {
        echo "Error al enviar el mensaje.";
    }
}
?>
