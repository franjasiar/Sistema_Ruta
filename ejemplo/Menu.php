

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Información | Persona Natural</title>

 <!-- Google Font: Source Sans Pro -->
 <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../plantilla/dist/css/adminlte.min.css">


  <div class="card-header">

                <div class="card-header">
              
                <h3 class="card-title"></h3>

                <div class="card-tools">             
  
    </div>              
               
               
                <div class="form-group">
                
                <a href="indext.php" class="btn btn-primary"Primary>Form Juridico Persona Natural</a>

                </div>
              
             
                <div class="form-group">

                <a href="Juridico_P_Juridica.php" class="btn btn-primary"Primary>Form Jurídico Persona Juridica</a>
                
                </div>


                <div class="form-group">
                    
                <a href="Fuentes.php" class="btn btn-primary"Primary>Form Otras Fuentes</a>

                </div>

                <div class="form-group">
                
                <a href="Seguimiento.php" class="btn btn-primary"Primary>Form Juridico Seguimiento</a>

                </div>

                <div class="form-group">
                    
                    <a href="formulario_psicosocial.php" class="btn btn-primary"Primary>Atención Psicosocial</a>
    
                    </div>
  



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

	<table border="2" >
		<tr>
			<td>Nombre</td>
			<td>Correo</td>
			<td>Rol</td>
			<td>Contraseña</td>
			<td>Confirmar Contraseña</td>	
      <td>Aceptar Términos</td>	
      <td>Id Usuario</td>	
		</tr>

		<?php 
		$sql="SELECT * from tbl_usuario";
		$result=mysqli_query($conexion,$sql);

		while($mostrar=mysqli_fetch_array($result)){
		 ?>

		<tr>
			<td><?php echo $mostrar['Nombre'] ?></td>
			<td><?php echo $mostrar['Correo Electrónico'] ?></td>
			<td><?php echo $mostrar['Rol'] ?></td>
			<td><?php echo $mostrar['Contraseña'] ?></td>
			<td><?php echo $mostrar['Confirmar Contraseña'] ?></td>
            <td><?php echo $mostrar['Aceptar Términos'] ?></td>
            <td><?php echo $mostrar['id_usuario'] ?></td>
		</tr>
	<?php 
	}
	 ?>
	</table>

</body>
</html>

  
  
  