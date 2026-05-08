<?php session_start() ?>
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
			<h2>¿Está Registrado? Verifique</h2>
			<form action="verificar.php" method="post" enctype="multipart/form-data">
				<input type="text" name="usuario" placeholder="Usuario" required max="15">
				<input type="password" name="clave" placeholder="Clave" required maxlength="15" minlength="4">
				<input type="submit" value="Verificar">
			</form>

			<?php
			if (isset($_GET['ok_verificacion'])) {
				echo "<h4>Usuario registrado en nuestra base de datos...</h4>";
			}
			if (isset($_GET['error_verificacion'])) {
				echo "<h4>Su usuario ya se encuentra registrado</h4>";
			}
			?>

		</section>

		<aside>
			<h2>Registro de Clientes</h2>
			<div id="formulario">
				<form action="registrar.php" method="post" enctype="multipart/form-data">
					<input type="text" name="nombre" placeholder="Nombre" max="30" required>
					<input type="text" name="apellido" placeholder="Apellido" max="50" required>
					<input type="email" name="email" placeholder="Email" required max="100">
					<input type="text" name="usuario" placeholder="Usuario" required max="15">
					<input type="password" name="clave" placeholder="Clave" required maxlength="15" minlength="4">
					<input type="submit" value="Registrar">
				</form>

				<?php
				if (isset($_GET['ok'])) {
					echo "<h4>¡Felicitaciones! Usuario Registrado...</h4>";
				}
				if (isset($_GET['error'])) {
					echo "<h4>Datos incorrectos, verifique...</h4>";
				};
				?>

			</div>

		</aside>

		<footer>
			<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
		</footer>

	</div>
</body>

</html>