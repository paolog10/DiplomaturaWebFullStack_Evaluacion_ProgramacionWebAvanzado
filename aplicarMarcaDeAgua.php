<?php
	$img="imagenes/imagenDescarga.jpg";
	$marcaDeAgua="imagenes/marca.png";

	$img2=imagecreatefromjpeg($img);
	$img_marcaDeAgua=imagecreatefrompng($marcaDeAgua);

	imagecopy($img2, $img_marcaDeAgua, 550, 155, 0, 0, imagesx($img_marcaDeAgua), imagesy($img_marcaDeAgua));
	//(imagesx($img2)/2-(imagesx($img2)/2), (imagesy($img2)/2-(imagesy($img2)/2)

	header("Content-Type:image/jpeg");
	imagejpeg($img2);
	
?>
