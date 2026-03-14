<?php 
	//$conexion=conexion();
	//require_once "conexion.php";
	
$servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd );




	$n=$_POST['Nombre'];
	$c=$_POST['Correo Electrónico'];
	$r=$_POST['Rol'];
	$co=$_POST['Contraseña'];
	$rco=$_POST['Confirmar Contraseña'];
	$t=$_POST['Aceptar Términos'];
	

	$sql="INSERT into tbl_usuario (`Nombre`, `Correo Electrónico`, `Rol`, `Contraseña`, 
	`Confirmar Contraseña`, `Aceptar Términos`, `id_usuario`)
								values ('$n','$c','$r','$co','$rco','$t','')";
	echo $result=mysqli_query($conexion,$sql);

 ?>


