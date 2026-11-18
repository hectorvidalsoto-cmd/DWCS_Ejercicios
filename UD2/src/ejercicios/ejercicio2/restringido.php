<?php
    session_start();
    if(isset($_SESSION['acceso'])) {
        $nombre = $_SESSION['acceso'];
    } else {
        session_unset();
        header("location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sección restringida</title>
</head>
<body>
    <h1>Sección restringida</h1>
    Estás logueado con el usuario <?= $nombre ?>. Pulsa aquí para salir: <a href="login.php?sesion=no">Logout</a>
    <p>
        Esta sección esta restringida solo para los usuarios que están registrados.
    </p>
</body>
</html>