<?php 

	$img="imagenes/unidad4.jpg";
	$fuente=imagecreatefromjpeg($img);
	$alto=150;
	$ancho=150;
	$imgAncho=imagesx($fuente);
	$imgAlto=imagesy($fuente);

	$imgThumbnail=imagecreatefromjpeg($ancho, $alto);
	imagecopyresized($imgThumbnail, $fuente, 0, 0, 0, 0, $ancho, $alto, $imgAncho, $imgAlto);
	
	imagejpeg($imgThumbnail, 'imagenes/unidad4Thumbnail.jpg');
	echo '<img src="imagenes/unidad4Thumbnail.jpg">';
	
	// $img="imagenes/unidad4.jpg";
	// $src_img=imagecreatefromjpeg($img);
	// $alto=150;
	// $ancho=150;
	// $dst_img=imagecreatetruecolor($ancho, $alto);
	// $imagen=imagecreatefromjpeg($ancho, $alto);
	// imagecopyresized($dst_img, $src_img, 0, 0, 0, 0, $ancho, $alto, imagesx($src_img), imagesy($src_img));
	// imagejpeg($dst_img, 'imagenes/unidad4Thumb.jpg');
	// imagecopyresized($imagen, $src_img, 0, 0, 0, 0, $ancho, $alto, imagesx($src_img), imagesy($src_img));
	// imagejpeg($imagen, 'imagenes/unidad4Thumb2.jpg');
	// imagedestroy($dst_img);
	// echo '<img src="imagenes/unidad4Thumb.jpg">';
	// echo '<img src="imagenes/unidad4Thumb2.jpg">';

?>

