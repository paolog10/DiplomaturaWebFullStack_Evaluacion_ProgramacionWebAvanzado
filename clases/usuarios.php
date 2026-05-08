<?php

    class Usuario
    {
        private $nombreU6;
        private $apellidoU6;
        private $edadU6;

        function __construct($nombre, $apellido, $edad)
        {
            $this->nombreU6 = $nombre;
            $this->apellidoU6 = $apellido;
            $this->edadU6 = $edad;
        }
        
        public function imprime_caracteristicas()
        {
            echo "<p><strong>- Nombre: </strong>". $this->nombreU6 . "</p>";
            echo "<p><strong>- Apellido: </strong>" . $this->apellidoU6 . "</p>";
            echo "<p><strong>- Edad: </strong>" . $this->edadU6 . "</p>";            
        }
    }
?>