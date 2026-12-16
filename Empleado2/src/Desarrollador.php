<?php 

class Desarrollador extends Empleado{
     private $plusTecnico;
     private $lenguajePrincipal;
     

     public function __construct($nobre, $dni, $salarioBase,$plusTecnico, $lenguajePrincipal){
        parent::__construct($nobre, $dni, $salarioBase);
        $this->plusTecnico=$plusTecnico;
        $this->lenguajePrincipal=$lenguajePrincipal;
    }
    
    #[Override]
    public function calcularSalario(){
        return $this->salarioBase + $this->plusTecnico;
    }
}


?>