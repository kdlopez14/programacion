<?php 
require_once 'autoload.php'; 

$perro = new Perro('Duque');
$perro->presentacion();
$perro->hacerSonido();


$gato = new Gato('Minato');
$gato->presentacion();
$gato->hacerSonido();

?>