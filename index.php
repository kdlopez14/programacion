<?php 
require_once 'animal.php';

$perro = new Perro('pepe');
$perro->hacerSonido();
$perro->presentacion();

$gato = new Gato('mimi');
$gato->hacerSonido();
$gato->presentacion();