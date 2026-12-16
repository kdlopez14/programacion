<?php 
require_once 'autoload.php';
$sumaSalarios = 0;

$desarrollador1 = new Desarrollador('Pedro', '35545655J', '1200', 400, 'JAVA');
$desarrollador2 = new Desarrollador('Miriam', '35545688K', '1200', 300, 'PHP');

$comercial1 = new Comercial('Pablo', '76745655J', '900', 4, 20 );
$comercial2 = new Comercial('Carlos', '26551655G', '900', 7, 20 );

$plantilla = [$desarrollador1, $desarrollador2, $comercial1, $comercial2];


foreach($plantilla as $empleado){
    
    $nombre = $empleado->getNombre();
    $salarioFinal = $empleado->calcularSalario();
    $puesto = $empleado instanceof Desarrollador? 'Desarrollador': 'Comercial';
    echo $nombre. " es ". $puesto . " y cobra " . $salarioFinal . " euros <br>";
    $sumaSalarios += $empleado->calcularSalario();
}

echo "El coste total de las nóminas es: ". $sumaSalarios;

?>