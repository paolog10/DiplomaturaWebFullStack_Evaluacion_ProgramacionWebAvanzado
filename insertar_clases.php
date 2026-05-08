<?php 
    //primero, incluir archivo de conexion
    include("datos_conexion.php");

    //declaro las variables
    $unidad_U1=$_POST['unidad'];
    $fecha_U1=$_POST['fecha'];

    //ejecucion de la sentencia sql
    mysqli_query($datos_bd, "INSERT INTO clases VALUES (DEFAULT, '$unidad_U1', '$fecha_U1')");

    //redireccionar
    header("Location: unidad1.php?ok");
?>
