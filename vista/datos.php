<?php 

	$conexion=mysqli_connect('localhost','root','','juridico');

 ?>


<!DOCTYPE html>
<html>
<head>
	<title>mostrar datos</title>
</head>
<body>

<br>

	<table border="1" >
		<tr>
			<td>Nombre</td>
			<td>Género</td>
			<td>Comuna</td>
			<td>Fecha del Hecho</td>
			<td>Hechos</td>	
            <td>Remisión Caso</td>	
            <td>Entidad (Remisión)</td>	
		</tr>

		<?php 
		$sql="SELECT * from formulario";
		$result=mysqli_query($conexion,$sql);

		while($mostrar=mysqli_fetch_array($result)){
		 ?>

		<tr>
			<td><?php echo $mostrar['nombre'] ?></td>
			<td><?php echo $mostrar['genero'] ?></td>
			<td><?php echo $mostrar['comuna'] ?></td>
			<td><?php echo $mostrar['fecha'] ?></td>
			<td><?php echo $mostrar['hechos'] ?></td>
            <td><?php echo $mostrar['remision'] ?></td>
            <td><?php echo $mostrar['entidad'] ?></td>
		</tr>
	<?php 
	}
	 ?>
	</table>

</body>
</html>