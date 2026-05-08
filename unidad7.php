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
				<?php
				include("botonera.php");
				include("recursos.php");
				// include("comprar.php");
				// include("eliminar.php");
				?>
			</nav>
		</header>

		<section>
			<h2>Tabla "productos" MySQL</h2>
			<table class="colapsado" border="1">
				<tr class=" listaProductos">
					<td>Código</td>
					<td>Producto</td>
					<td>Descripción</td>
					<td>Precio</td>
					<td>Comprar</td>
				</tr>
				<?php
				$listar_datos = $producto->ListarTodosLosProductos();
				for ($i = 0; $i < count($listar_datos); $i++) {
				?>
					<tr class="listaProductos2">
						<td><?php echo $listar_datos[$i]['codigo']; ?></td>
						<td><?php echo $listar_datos[$i]['producto']; ?></td>
						<td><?php echo $listar_datos[$i]['descripcion']; ?></td>
						<td><?php echo $listar_datos[$i]['precio']; ?></td>
						<td><a href="comprar.php?codigo=<?php echo $listar_datos[$i]['codigo']; ?>&&producto=<?php echo $listar_datos[$i]['producto']; ?>&&descripcion=<?php echo $listar_datos[$i]['descripcion']; ?>&&precio=<?php echo $listar_datos[$i]['precio']; ?>"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
									<path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3 0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5 2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z" />
								</svg></a></td>
					</tr>
				<?php } ?>
			</table>
		</section>

		<aside>
			<h2>Tabla "compras" MySQL</h2>
			<?php
				$listar_datos = $carrito->listarProductoCarrito();
			 	if (empty($listar_datos)) { //condición para mostrar mensaje si el carrito está vacío
					echo "<p class='ups'><strong>¡Ups, no hay compras!</strong></p>";
				} else {  
			?>
				<table class="tablaCompras" border="1">
					<tr class="listaCompras">
						<td>Código</td>
						<td>Producto</td>
						<td>Descripción</td>
						<td>Precio</td>
						<td>Eliminar</td>
					</tr>
					<?php
						$listar_datos = $carrito->listarProductoCarrito();
						for ($i = 0; $i < count($listar_datos); $i++) {
					?>
						<tr>
							<td><?php echo $listar_datos[$i]['codigo']; ?></td>
							<td><?php echo $listar_datos[$i]['producto']; ?></td>
							<td><?php echo $listar_datos[$i]['descripcion']; ?></td>
							<td><?php echo $listar_datos[$i]['precio']; ?></td>
							<td><a href="eliminar.php?codigo=<?php echo $listar_datos[$i]['codigo']; ?>"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
										<path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z" />
									</svg></a></td>
						</tr>
					<?php } ?>
				</table>
			<?php } ?>
		</aside>

		<footer>
			<a href="https://site.elearning-total.com/courses/?com=lb">Programación en PHP y MySQL - Nivel Avanzado</a>
		</footer>

	</div>
</body>

</html>