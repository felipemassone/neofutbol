<?php
// 1. Capturamos los datos que vienen del formulario
// $_POST['name'] busca el campo con ese 'name' en el HTML
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$asunto_form = $_POST['asunto'];
$mensaje = $_POST['mensaje'];

// 2. Configuración del correo
// AQUI PONÉ TU CORREO REAL donde querés recibir las consultas
$destinatario = "massonefelipe9@gmail.com"; 

$asunto_email = "Nuevo contacto Web: " . $asunto_form;

// 3. Armamos el cuerpo del mensaje (lo que vas a leer)
$cuerpo = "Has recibido una nueva consulta desde la web.\n\n";
$cuerpo .= "Nombre: " . $nombre . " " . $apellido . "\n";
$cuerpo .= "Email: " . $email . "\n";
$cuerpo .= "Teléfono: " . $telefono . "\n";
$cuerpo .= "Asunto: " . $asunto_form . "\n";
$cuerpo .= "Mensaje: \n" . $mensaje . "\n";

// 4. Cabeceras para que no vaya a SPAM (Importante)
$headers = "From: web@mbequipamiento.com.ar" . "\r\n" .
           "Reply-To: " . $email . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// 5. Enviamos el mail
// La función mail() devuelve TRUE si se aceptó para envío
if(mail($destinatario, $asunto_email, $cuerpo, $headers)) {
    // Si salió bien, redirigimos al usuario a la página de contacto con éxito
    echo "<script>alert('¡Mensaje enviado con éxito! Nos contactaremos a la brevedad.'); window.location.href='contacto.html';</script>";
} else {
    // Si falló
    echo "<script>alert('Hubo un error al enviar el mensaje. Por favor intentá de nuevo.'); window.location.href='contacto.html';</script>";
}
?>