<?php
    include ("recursos.php");

    $carrito->eliminarProductoCarrito($_GET['codigo']);
    
    header("Location: unidad7.php?ok");
?>