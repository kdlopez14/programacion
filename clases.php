<?php 
    //area del perimetro de un triangulo 
    class Triangle {

        public $a;
        public $b;
        public $c; 

        public function __construct($a , $b, $c){
            $this->a= $a;
            $this->b= $b;
            $this->c= $c;
        }

        public function heron(){
            $s = ($this->a + $this->b + $this->c)/2;
            $a = sqrt($s*($s - $this->a)*($s - $this->b)*($s - $this->c));
            echo "El Perímetro es: $s <br> El área es: $a <br>";
        }
        
    }

    $triangulo = new Triangle(4,6,4); 
    $triangulo->heron();

    //Average 

    class Average{
        public $a;
        public $b;
        public $c; 

        public function __construct($a , $b, $c){
            $this->a= $a;
            $this->b= $b;
            $this->c= $c;
        }

        public function promedio(){
            $p = ($this->a + $this->b + $this->c)/3;
            return $p;
        }
    }

    $average = new average(4,5,6);
    $p = $average->promedio();
    echo "El promedio es: ". $p;

    //Empleado 
        class Empleado {

            public function __construct(
                public $nombre,
                public $salarioHora,
                public $horasDia){} 

            public function getInfo (){
                $salDiario = $this->salarioHora * $this->horasDia ; 
                $salMensual = $salDiario * 20;
                return $salMensual;
            }
            public function AddSal($sueldo){
                if($sueldo<500){
                    $this->salarioHora+=10;
                }
            }
            public function Addwork (){
                if($this->horasDia>6){
                    $this->salarioHora += 5; 
                }
            }
            
        }

        $empleado = new empleado('lalo', 7, 4);
        $empleado->addSal($empleado->getInfo());
        echo "<br>El empleado cobra: ". $empleado->getInfo(). " euros<br>"; 
      ?>  

<!--class complex -->
    <form method="get" action=#>
        <label>Número complejo:</label>
        <input name="a" type="number" placeholder="a">
        <span>+</span>
        <input name="b" type="number" placeholder="b">
        <span>i</span>
        <input type="submit" value="enviar">
    </form>
<?php

    class Complex{
        public $a;
        public $b;

        public function __construct($a, $b){
            $this->a=$a;
            $this->b=$b;
        }
        public function mostrar(){
            echo $this->a.$this->b.'i';
        }
        public function suma($a, $b){
            $total = ($a + $this->a)." ".($b + $this->b).'i';
            return $total;
        }
        public function resta($a,$b){
            $total = ($a - $this->a)." ".($b - $this->b).'i';
            return $total;
        }
        public function multiplicacion($a,$b){
            $total=(($a*$this->a)-($b*$this->b))+(($a*$this->a)+($b*$this->b))."i";
            return $total;
        }
    }
    if(isset($_GET['a']) && isset($_GET['b'])){
        $num1 = new Complex($_GET['a'], $_GET['b']);
        $num2 = new Complex($_GET['b'], $_GET['a']);

        $num1->mostrar();

        $suma = $num1->suma($num2->a, $num2->b);
        $resta = $num1->resta($num2->a, $num2->b);
        $multiplicacion = $num1->multiplicacion($num2->a, $num2->b);

        echo "suma: ". $suma . "<br>resta: ".$resta." <br>multiplicacion: ".$multiplicacion;

    }
    //MATRIX 
    echo "<br><br>matrix<br><br>";
    class Matrix{
        public $filas;
        public $columnas;
        public $matrix; 

        public function __construct ($f, $c){
            $this->filas=$f;
            $this->columnas=$c;
            for($i=0; $i<$f; $i++){
                for($j=0; $j<$c; $j++){
                    $this->matrix[$i][$j]=rand(1,9);
                }
            }
        }
        public function getFilas(){
            return $this->filas;
        }
        public function getColumnas(){
            return $this->columnas;
        }
        public function insertar($i, $j, $valor){
            $this->matrix[$i][$j]=$valor;
        }
        public function mostrarTabla(){
            echo "
            <html>
            <body>
                <table border=1px solid black>";
                    for($i=0; $i<$this->filas; $i++){
                        echo "<tr>";
                        for($j=0; $j<$this->columnas; $j++){
                            echo "<td>".$this->matrix[$i][$j]."</td>";
                        }
                        echo "</tr>";
                    }
                    echo "
                </table>
            </body>
            </html>";
        }
        public function sumarMatrix ($matrix){
            if($this->filas == $matrix->filas && $this->columnas == $matrix->columnas){
                $matrixSuma=[];
                for($i=0; $i<count($this->matrix); $i++){
                    for($j=0; $j<count($this->matrix[$i]); $j++){
                        $matrixSuma[$i][$j]= $matrix->matrix[$i][$j] + $this->matrix[$i][$j];
                    }
                }
                return $matrixSuma;
            }else{
                echo "Arrays cannot be added"; 
            }
            
        }
    
    }

    $matrix = new Matrix(3,2);
    $matrix2 = new Matrix(2,3);

    $matrix->mostrarTabla();
    $matrix2->mostrarTabla();

    print_r($matrix->sumarMatrix($matrix2));
    
 //falta la multiplicación 