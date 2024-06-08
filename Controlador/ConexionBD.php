<?php
class ConexionBD
{

    private  $DireccionIP = "";
    private $BaseDeDatos = "";
    private $Usuario = "";
    private $Contrasenya = "";

    public function __construct()
    {
        $this->DireccionIP = "192.168.56.112";
        $this->BaseDeDatos =  "TaCoMoLoCo";
        $this->Usuario = "postgres";
        $this->Contrasenya = "linux";
    }

    public function ObtenerConexion()
    {
        try {
            $conexion = new PDO("pgsql:host=$this->DireccionIP; dbname=$this->BaseDeDatos", $this->Usuario, $this->Contrasenya);
        } catch (PDOException  $e) {
            echo ("no nice  $e");
        }
        return $conexion;
    }
}
