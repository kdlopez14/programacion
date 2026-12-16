<?php 

class Comercial extends Empleado{
     private $ventasRealizadas;
     private $porcentajeComision;

     public function __construct($nobre, $dni, $salarioBase,$ventasRealizadas, $porcentajeComision ){
        parent::__construct($nobre, $dni, $salarioBase);
        $this->ventasRealizadas=$ventasRealizadas;
        $this->porcentajeComision=$porcentajeComision;
    }
    
    #[Override]
    public function calcularSalario(){
        return $this->salarioBase += ($this->ventasRealizadas*$this->porcentajeComision)/100;
    }
}


?>