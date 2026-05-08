<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="estilos.css">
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
			<h2>Datos del Usuario</h2>
			<?php include("caract_usuarios.php") ?>
		</section>
		<aside>
			<h2>Formulario</h2>
			<div id="formulario">
				<form action="unidad6.php" method="post" enctype="multipart/form-data">
					<input type="text" name="nombre" placeholder="Nombre" max="30" required>
					<input type="text" name="apellido" placeholder="Apellido" max="50 required">
					<input type="number" name="edad" placeholder="Edad" required min="18">
					<input type="submit" value="Enviar">
				</form>

			</div>
		</aside>
		<footer>
			<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
		</footer>

	</div>
</body>

</html>