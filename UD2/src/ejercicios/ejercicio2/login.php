<?php
//Si el usuario y la contraseña COINCIDEN entonces creo una variable de sesión que me diga que está logueado.
require_once "funciones.php";

if(isset($_SESSION['acceso'])) {
    header("location: restringido.php");
}


if($_SERVER["REQUEST_METHOD"] === "POST") {
    $pass = $_POST['pass'] ?? null;
    $nic = $_POST['nic'] ?? null;
    $rec = $_POST['recordar'] ?? null;
    if(isset($nic) && isset($pass) && !empty($nic) && !empty($pass)) {
        if(comprobar_usuario($_POST['nic'],$_POST['pass'])) {
            session_start();
            $_SESSION['acceso'] = $nic;
            if($rec = "on") {
                setcookie(
                    name: "recuerdame",
                    value: $nic,
                    expires_or_options: time() + 2592000,
                    path: "/ejercicios/ejercicio2",
                    domain: "",
                    secure: true,
                    httponly: true
                );
            }
            header("location: restringido.php");
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <fieldset>
        <form action="" method="post">
            <label for="nic">Nombre de usuario (nic)</label><br>
            <input type="text" name="nic"><br>
            <label for="pass">Contraseña</label><br>
            <input type="password" name="pass"><br>
            <input type="checkbox" name="recordar">
            <label for="recordar">Recuérdame</label><br>
            <button type="submit">Acceder</button>
        </form>
    </fieldset>
    <a href="registro.php">Registrar usuario</a>

</body>

</html>