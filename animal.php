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
        echo "Hola me llamo: ". $this->nombre;
    }

}
 class Perro extends Animal{
    //override
    function __construct($nombre){
        parent::__construct($nombre);
    }
    function hacerSonido(){
        echo "Guau";
    }
   
 }

 class Gato extends Animal{

    function hacerSonido(){
        echo "Miau";
    }
    
 }






