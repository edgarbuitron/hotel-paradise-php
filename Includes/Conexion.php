<?php
class Conexion{

    
    private $servidor = "sql113.infinityfree.com";  // ← ESTE ES EL HOST CORRECTO
    private $usuario = "if0_40241798";
    private $pass = "lKsdDiK27dtE3";
    private $bd = "if0_40241798_hotel";  // El nombre exacto de tu BD

    public $enlace;

    public function conectar(){
        $this->enlace = mysqli_connect($this->servidor,$this->usuario,$this->pass,$this->bd);
        if(mysqli_connect_errno()){
            die('Ocurrio un error en la conexion: ' + mysqli_connect_errno());
        }
    }

}
?>