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
		<h2>Consultas</h2>
	</section>
	
	<aside>
		<h2>Formulario</h2>
		<div id="formulario">
			<form action="cargar.php" method="post" enctype="multipart/form-data">
				<input type="text" name="nombre" placeholder="Nombre" max="30" required>
				<input type="text" name="apellido" placeholder="Apellido" max="50 required">
				<input type="email" name="email" placeholder="Email" required>
				<textarea type="textarea" name="consulta" placeholder="Comentario" cols="35" rows="8" required></textarea>
				<input type="text" name="codigoCaptcha" placeholder="Código de verificación" required>
				<?php 
				 	function textoCaptcha(){ //creamos secuencia de caracteres
				 		$texto = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!$%=?+*";
				 		$codigo = "";

					 	for ($i=0; $i < 6; $i++) { 
					 		$codigo .= $texto[rand(0, 69)]; // .= me concatena 
					 	}
				 		return $codigo;	
				 	}

				 	$_SESSION['captcha'] = textoCaptcha();

				?>
				<img src="crearImagenCaptcha.php">
				<input type="submit" value="Enviar">
			</form>

			<?php
				if (isset($_GET['ok'])) {
					echo "<h4>¡Felicitaciones! Los datos se cargaron con éxito...</h4>";
				}

				if(isset($_GET['error'])) { 
					echo "<h4>Código incorrecto, vuelva a ingresarlo...</h4>";};
			?>

		</div>
  	</aside>
	
	<footer>
		<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
	</footer>
 
</div>
</body>
</html>
