<?php
    //conexion con la base de datos
    $datos_bd=mysqli_connect("Localhost", "root", "", "phpavanzado");

    //ejecutamos la sentencia sql
    //$result=mysqli_query($datos_bd, "SELECT * FROM clases");
    $result=mysqli_query($datos_bd, "SELECT *, DATE_FORMAT(fecha, '%d/%m/%Y') AS fecha FROM clases");
?>