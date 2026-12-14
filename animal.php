<?php 

class Animal{
    protected $nombre;
     
    function __construct($nombre=""){
        $this->nombre = $nombre;
    }
    
    function hacerSonido(){
        echo "sonido genérico";
    }

}
 class Perro extends Animal{

    function hacerSonido(){
        echo "Guau";
    }

 }

 class Gato extends Animal{

    function hacerSonido(){
        echo "Miau";
    }
    
 }






