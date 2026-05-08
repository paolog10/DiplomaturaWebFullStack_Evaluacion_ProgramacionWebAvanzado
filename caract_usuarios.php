<?php
    include("clases/usuarios.php");

    if ($_POST) { //instanciar la clase usuario con info que viene del formulario
        $nombreU6 = $_POST['nombre'];
        $apellidoU6 = $_POST['apellido'];
        $edadU6 = $_POST['edad'];

        $usuario = new Usuario($nombreU6, $apellidoU6, $edadU6);

        $usuario->imprime_caracteristicas();
    }

?>