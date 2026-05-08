<?php
    include ("clases/basededatos.php");
    include ("clases/carrito.php");
    include ("clases/producto.php");

    define('SERVIDOR', 'localhost'); //define una constante
    define('USUARIO', 'root');
    define('CLAVE', '');
    define('BASE', 'phpavanzado');
    
    $base = new BaseDeDatos(SERVIDOR, USUARIO, CLAVE, BASE);
    $carrito = new Carrito($base); //con esta clase listo los productos que se agregan a la tabla "compras" y muestro la posibilidad eliminar
    $producto = new Producto($base); //con esta clase traigo los productos de la tabla "productos" y muestro la posibilidad de comprar y agregar a la lista de compras
?>