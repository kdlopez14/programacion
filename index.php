<?php 
require_once 'autoload.php'; 

$perro = new Perro('pablo');
$perro->presentacion();
$perro->hacerSonido();


$gato = new Gato('mimi');
$gato->presentacion();
$gato->hacerSonido();

?>