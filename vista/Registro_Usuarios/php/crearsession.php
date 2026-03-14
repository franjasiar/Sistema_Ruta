<?php 
	session_start();

	$id_usuario=$_POST['valor'];

	$_SESSION['consulta']=$id_usuario;

	echo $id_usuario;

 ?>