<?php
    
    if ($_POST) {
        include("datos_conexion.php");

        $nombreU8 = $_POST['nombre'];
        $apellidoU8 = $_POST['apellido'];
        $emailU8 = $_POST['email'];
        $usuarioU8 = $_POST['usuario'];
        $claveU8 = password_hash($_POST['clave'], PASSWORD_DEFAULT, $arrayName = array('cost' => 4));
        //cost->proceso de encriptación nivel de seguridad 1 - 6
        //password_hash->encriptado

        mysqli_query($datos_bd, "INSERT INTO clientes VALUES ('$nombreU8', '$apellidoU8', '$emailU8', '$usuarioU8', '$claveU8')");

        header("Location: unidad8.php?ok");
    } else {
        header("Location: unidad8.php?error");
    }
    
?>