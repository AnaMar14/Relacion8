<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$error = "";
$barra=[
  [
    "TEXTO" => "Inicio",
    "ENLACE" => "/index.php",
    "ADICIONAL" => ">>"
  ],
 
  [
    "TEXTO" => "Inicio sesión",
    
  ]
];
// si hay un usuario ya validado, lo mandamos al inicio
if ($acceso->hayUsuario()) {
    header("Location: /index.php");
    exit; //exit hace que se deje de ejecutar este script
}

// si el usuario ha enviado el formulario de inicio de sesion
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nick = $_POST["nick"] ?? "";
    $pass = $_POST["contrasena"] ?? "";

    // comprobamos si el nick y contraseña coinciden
    if ($acl->esValido($nick, $pass)) {
        $codUsuario = $acl->getCodUsuario($nick);
        $nombre = $acl->getNombre($codUsuario);
        $permisos = $acl->getPermisos($codUsuario);

        // guardamos al usuario en la sesión 
        $acceso->registrarUsuario($nick, $nombre, $permisos);

        header("Location: /index.php");
        exit;
    } else {
        $error = "Nick o contraseña incorrectos.";
    }
}






//dibuja la plantilla de la vista
inicioCabecera("Mi aplicación");
cabecera();
finCabecera();
inicioCuerpo("INICIO SESIÓN",$barra);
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
function cuerpo(string $error)
{
?>
    <h2>Iniciar sesión</h2>

<?php if ($error !== ""){?>
    <p style="color: red;"><?= $error ?></p>
<?php } ?>


<form method="post">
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

