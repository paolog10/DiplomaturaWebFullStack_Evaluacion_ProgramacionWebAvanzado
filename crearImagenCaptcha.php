<?php
	session_start();
	header("Content-Type:image/jpeg");
	$imagen = imagecreate(100, 35);
	$colorFondo = imagecolorallocate($imagen, 230, 255, 255);
	$colorTexto = imagecolorallocate($imagen, 128, 43, 0);
	imagestring($imagen, 5, 20, 10, $_SESSION['captcha'], $colorTexto);
	imagejpeg($imagen);
	//session_destroy()
	
?>