<?php

    class Carrito
    {
        private $bd;

        function __construct($base) //$base viene de la clase basededatos.php
        {
            $this->bd = $base;
        }

        public function insertarProductoCarrito($codigo, $producto, $descripcion, $precio)
        {
            $respuesta = $this->bd->enviarConsulta("INSERT INTO compras VALUES ($codigo, '$producto', '$descripcion', $precio)");
            return $respuesta;
        }
        
        public function eliminarProductoCarrito($codigo)
        {
            $respuesta = $this->bd->enviarConsulta("DELETE FROM compras WHERE codigo = $codigo");
            return $respuesta;
        }

        public function listarProductoCarrito()
        {
            $respuesta = $this->bd->enviarConsulta("SELECT * FROM compras");
            return $respuesta;
        }
    }
    


?>