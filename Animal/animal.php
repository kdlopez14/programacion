<?php 

class Animal{
    protected $nombre;
     
    function __construct($nombre=""){
        $this->nombre = $nombre;
    }
    function hacerSonido(){
        echo "sonido genérico";
    }
    function presentacion(){
        echo "<br>Soy un animal llamado ". $this->nombre;
    }

}








