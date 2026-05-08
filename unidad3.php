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
	<section >
		<h2>Comentarios</h2>

		<div id="comentarios">
			<?php 
				include("comentarios.php");
				// $archivo = fopen('comentarios.txt', 'r');

				// while ($linea = fgets($archivo)) {
				// 	// echo $linea.'<br/>';
				// 	// $aux[] = $linea;   
				// 	// $linea++;
				// 	echo "<h5>Nombre y apellido: ".$nombreApellido."</h5>";
				// 	echo "<h5>Email: ".$email."</h5>";
				// 	echo "<h6>Fecha y hora: ".$dia." - ".$hora['hours'].":".$hora['minutes']."</h6>";
				// 	echo "<p>Comentario: ".$txt."</p>";
				// }

				// fclose($archivo);
			?>
		</div>
		
		
	</section>

	<aside>
		<h2>Formulario a completar</h2>
		<div id="formulario">
			<form action="unidad3.php" method="post" enctype="multipart/form-data">
				<input type="text" name="nombreApellido" placeholder="Nombre y Apellido" max="50" required>
				<input type="email" name="mail" placeholder="Email" required>
				<textarea type="textarea" name="textarea" placeholder="Comentario" cols="35" rows="8" required></textarea>
				
				<!--<textarea type="textarea" name="textarea" placeholder="Comentario" rows="6" required>-->
				<input type="submit" value="Enviar">
			</form>
		</div>
 	</aside>
	
	<!-- <section>
        <h2>Comentarios anteriores</h2>
        <?php
            
        ?>
    </section> -->

	<footer>
		<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
	</footer>
 
</div>
</body>
</html>