<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $texto = trim($_POST["mensaje"]);

    if ($nombre && $email && $texto) {
        $mensaje = "<h1>Formulario enviado correctamente</h1>
                    <p>Gracias, <strong>$nombre</strong>. Nos pondremos en contacto contigo en <strong>$email</strong>.</p>";
    } else {
        $mensaje = "<h1>Error al enviar</h1>
                    <p>Faltan campos por rellenar.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensaje enviado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class=\"resultado\">
        <?= $mensaje ?>
    </div>

    <a href=\"index.html\" class=\"btn\">Volver al inicio</a>

</body>
</html>
