<?php

    class Producto
    {
        private $bd;

        function __construct($base) //$base viene de la clase Basededatos.php
        {
            $this->bd = $base;
        }

        public function ListarTodosLosProductos()
        {
            $respuesta = $this->bd->enviarConsulta("SELECT * FROM productos");
            return $respuesta;
        }

    }

?>