<?php 

class Empleado{

    protected $nombre;
    protected $dni;
    protected $salarioBase;

    public function __construct($nombre, $dni, $salarioBase){
        $this->nombre=$nombre;
        $this->dni=$dni;
        $this->salarioBase=$salarioBase;
    }
    
    public function calcularSalario(){
        return $this->salarioBase;
    }
    public function getNombre(){
        return $this->nombre;
    }

}

?>