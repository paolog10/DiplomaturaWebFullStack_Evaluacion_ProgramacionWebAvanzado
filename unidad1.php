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

	<section id="agenda_clases">
		<h2>Agenda de clases</h2>

		<!--incluir archivos de conexion-->
		<?php 
			include("ver_clases.php"); 
			
			while ($renglon = mysqli_fetch_array($result)) {
		?>

		<div class="clasesU1">
			<h4><?php echo $renglon['unidad'];?></h4>
			<h5> - Fecha: <?php echo $renglon['fecha'];?></h5>
		</div>
        	
    	<?php } ?>
		
	</section>

	<aside>
		<h2>Formulario</h2>

		<div id="formulario">
			<form action="insertar_clases.php" method="post">
				<input type="text" name="unidad" placeholder="Unidad N°..." maxlength="30" required>
				<input type="date" name="fecha" placeholder="Fecha dd/mm/aaaa" maxlength="50" required>
				<input type="submit" value="Registrar">
			</form>
			<?php
				if (isset($_GET['ok'])) {
					echo "<h4>¡Felicitaciones! Los datos se cargaron con éxito...</h4>";
				}
			?>
		</div>
 	 </aside>
	<footer>
		<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
	</footer>
 
</div>
</body>
</html>