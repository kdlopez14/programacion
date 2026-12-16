<?php 

 class Gato extends Animal{

    function __construct($nombre){
        parent::__construct($nombre);
    }
    
    function presentacion(){
        echo "<br>Soy un gato llamado ". $this->nombre.":";
    }

    function hacerSonido(){
        echo " Miau<br>";
    }
 }
