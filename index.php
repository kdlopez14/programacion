<?php 
require_once 'animal.php';

$perro = new Perro('pepe');
$perro->hacerSonido();

$gato = new Gato('mimi');
$gato->hacerSonido();