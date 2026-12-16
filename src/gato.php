<?php 

 class Gato extends Animal{

    function presentacion(){
        echo "<br>Soy un gato llamado ". $this->nombre.":";
    }

    function hacerSonido(){
        echo " Miau<br>";
    }
 }
