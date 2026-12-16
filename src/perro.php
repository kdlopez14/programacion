 <?php 
 
 class Perro extends Animal{
    //override
    function __construct($nombre){
        parent::__construct($nombre);
    }
    function hacerSonido(){
        echo " Guau<br>";
    }
    function presentacion(){
        echo "<br>Soy un perro llamado ". $this->nombre .":";
    }
 }