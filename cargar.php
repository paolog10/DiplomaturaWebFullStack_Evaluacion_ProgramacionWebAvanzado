<?php
	session_start();
	if ($_POST['codigoCaptcha'] == $_SESSION['captcha']) {
			
		//primero, incluir archivo de conexion
	   	include("datos_conexion.php");

	   	//declaro las variables
		$nombre_U5=$_POST['nombre'];
		$apellido_U5=$_POST['apellido'];
		$email_U5=$_POST['email'];
		$consulta_U5=$_POST['consulta'];

		//ejecucion de la sentencia sql
		mysqli_query($datos_bd, "INSERT INTO consultas VALUES (DEFAULT, '$nombre_U5', '$apellido_U5', '$email_U5', '$consulta_U5')");

		//redireccionar
		header("Location: unidad5.php?ok");
	} else {
		header("Location: unidad5.php?error");
	}
?>