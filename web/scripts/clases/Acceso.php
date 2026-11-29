<?php

class Acceso{

    //variables
    private bool $_validado;
    private string $_nick;
    private string $_nombre;
    private array $_permisos;

    //constructor
    public function __construct()
    {
        //inicializamos por defecto
        $this->_validado=false;
        $this->_nick="";
        $this->_nombre="";
        $this->_permisos=[];


        //si existen datos de sesion, los volcamos
        if(isset($_SESSION["validado"]) && $_SESSION["validado"]===true){
            $this->_validado=true;
            $this->_nick=$_SESSION["nick"] ?? "";
            $this->_nombre=$_SESSION["nombre"] ?? "";
            $this->_permisos=$_SESSION["permisos"] ?? [];
        }
    }

    public function registrarUsuario(string $nick, string $nombre, array $permisos):bool{
        $this->_validado = true;
        $this->_nick = $nick;
        $this->_nombre = $nombre;
        $this->_permisos = $permisos;

        // guardamos los datos en la sesión 
        $_SESSION["validado"] = true;
        $_SESSION["nick"] = $nick;
        $_SESSION["nombre"] = $nombre;
        $_SESSION["permisos"] = $permisos;

        return true;
    }

    public function quitarRegistroUsuario(): bool{
        $this->_validado=false;
        $this->_nick="";
        $this->_nombre="";
        $this->_permisos=[];

        //limpiamos los datos de la sesion con unset 
         unset($_SESSION["validado"], $_SESSION["nick"], $_SESSION["nombre"], $_SESSION["permisos"]);

        return true;
    }

    public function hayUsuario(): bool
    {
        return $this->_validado;
    }

    public function puedePermiso(int $numero):bool{
         //si no esta validado no tiene permisos
        if (!$this->_validado) {
            return false;
        }
        if (isset($this->_permisos[$numero]) && $this->_permisos[$numero] === true){
            return true;
        }

        return false;
    }

    public function getNick(): string
    {
        return $this->_nick;
    }

    public function getNombre(): string
    {
        return $this->_nombre;
    }


}