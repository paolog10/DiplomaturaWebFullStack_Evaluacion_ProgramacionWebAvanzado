<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="estilos.css">
	<!-- //**estaba mal linkeadoel css de lightbox y agregué el de boostrap para acomodarlo centradamente. */ -->
	<link rel="stylesheet" href="css/lightbox.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

</head>

<body>
	<div class="container">
		<header>
			<h1>Programación en PHP y MySQL - Nivel Avanzado</h1>

			<nav>
				<?php include("botonera.php"); ?>
			</nav>
		</header>
		<section>
			<h2>Imagen con marca de agua</h2>
			<img src="aplicarMarcaDeAgua.php" class="ajuste">
		</section>

		<aside>
			<h2>Imagen Thumbnail</h2>
			<!-- //**una vez linkeado ahora si toma los valores */ -->
			<div class="mb-2">

				<a href="imagenes/unidad4.jpg" data-lightbox="image-1" data-title="Imagen en tamaño original">
					<img src="imagenes/unidad4Thumbnail.jpg" alt="Imagen miniatura" class="rounded mx-auto d-block">
					<!-- <img src="imagenes/unidad4Thumb.jpg">
					<img src="imagenes/unidad4Thumb2.jpg"> -->
				</a>

			</div>

		</aside>
		<footer>
			<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
		</footer>

	</div>
	<script type="text/javascript" src="js/lightbox-plus-jquery.js"></script>
	<script type="text/javascript" src="js/lightbox.js"></script>
</body>

</html>