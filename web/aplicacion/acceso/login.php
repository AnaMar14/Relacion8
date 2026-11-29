<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$error = "";

// 1. Si ya estaba validado, lo mandamos al inicio
if ($acceso->hayUsuario()) {
    header("Location: /index.php");
    exit;
}

// 2. PROCESAMIENTO: Se ejecuta solo cuando el usuario pulsa "Entrar" (envía el formulario)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nick = $_POST["nick"] ?? "";
    $pass = $_POST["contrasena"] ?? "";

    // Comprobamos en la ACL si el nick y contraseña coinciden
    if ($acl->esValido($nick, $pass)) {
        $codUsuario = $acl->getCodUsuario($nick);
        $nombre = $acl->getNombre($codUsuario);
        $permisos = $acl->getPermisos($codUsuario);

        // Guardamos al usuario en la sesión usando Acceso
        $acceso->registrarUsuario($nick, $nombre, $permisos);

        header("Location: /index.php");
        exit;
    } else {
        $error = "Nick o contraseña incorrectos.";
    }
}

$barra=[
     [
       "TEXTO"=> "Inicio",
       "ENLACE" =>"/index.php",
     ],
       [ 
       "TEXTO"=> "Relación 1",   
       "ENLACE" =>"/aplicacion/relacion1/index.php",
     ], 
       [ 
       "TEXTO"=> "Ejercicio 1",   
     ] 
];
//datos basicos




//dibuja la plantilla de la vista
inicioCabecera("Mi aplicación");
cabecera();
finCabecera();
inicioCuerpo("EJERCICIO 1");
cuerpo($error);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    
<!--esto va en el head-->
<?php

}

//vista
function cuerpo($error)
{
?>
    <h2>Iniciar sesión</h2>

<?php if ($error !== ""): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<!-- Este es el formulario cuyos campos "nick" y "contrasena" recoges arriba -->
<form action="" method="post">
    <label for="nick">Nick:</label>
    <input type="text" name="nick" id="nick" required>
    <br><br>
    <label for="contrasena">Contraseña:</label>
    <input type="password" name="contrasena" id="contrasena" required>
    <br><br>
    <button type="submit">Entrar</button>
</form>

<?php
finCuerpo();
?>
   
<?php

   
}

//al final se ponen las funciones

