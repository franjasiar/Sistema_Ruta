<?php 
	require_once "conexion.php";
	$conexion=conexion();
	$id_usuario=$_POST['id_usuario'];

	$sql="DELETE from tbl_usuario where id_usuario='$id_usuario'";
	echo $result=mysqli_query($conexion,$sql);
 ?>