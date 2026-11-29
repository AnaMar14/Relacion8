<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$acceso->quitarRegistroUsuario();
header("Location: /index.php");
exit;
