<?php 
	require_once "conexion.php";
	$conexion=conexion();
	
	$n=$_POST['Nombre'];
	$c=$_POST['Correo Electrónico'];
	$r=$_POST['Rol'];
	$co=$_POST['Contraseña'];
	$rco=$_POST['Confirmar Contraseña'];
	$t=$_POST['Aceptar Términos'];
	$id=$_POST['id_usuario'];

	$sql="UPDATE tbl_usuario set `Nombre`='$n',
								`Correo Electrónico`='$c',
								`Rol`='$r',
								`Contraseña`='$co',
								`Confirmar Contraseña`='$rco',
								`Aceptar Términos`='$t'
								
				where id_usuario='$id_usuario'";


 	echo $result=mysqli_query($conexion,$sql);

 ?>
 