<?php 
  session_start();

  unset($_SESSION['consulta']);

 ?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>Usuarios</title>
	<link rel="stylesheet" type="text/css" href="librerias/bootstrap/css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="librerias/alertifyjs/css/alertify.css">
	<link rel="stylesheet" type="text/css" href="librerias/alertifyjs/css/themes/default.css">
  <link rel="stylesheet" type="text/css" href="librerias/select2/css/select2.css">

	<script src="librerias/jquery-3.2.1.min.js"></script>
  <script src="js/funciones.js"></script>
	<script src="librerias/bootstrap/js/bootstrap.js"></script>
	<script src="librerias/alertifyjs/alertify.js"></script>
  <script src="librerias/select2/js/select2.js"></script>
</head>
<body>

	<div class="container">
    <div id="buscador"></div>
		<div id="tabla"></div>
	</div>

	<!-- Modal para registros nuevos -->


<div class="modal fade" id="modalNuevo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Agrega nuevo usuario</h4>
      </div>
      <div class="modal-body">
        	<label>Nombre</label>
        	<input type="text" name="" id="nombre" class="form-control input-sm">
        	<label>Correo Electrónico</label>
        	<input type="text" name="" id="correo" class="form-control input-sm">
        	<label>Rol</label>
        	<input type="text" name="" id="rol" class="form-control input-sm">
        	<label>Contraseña</label>
        	<input type="text" name="" id="contraseña" class="form-control input-sm">
          <label>Confirmar Contraseña</label>
        	<input type="text" name="" id="rcontraseña" class="form-control input-sm">
          <label>Aceptar Términos</label>
        	<input type="text" name="" id="terminos" class="form-control input-sm">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal" id="guardarnuevo">
        Agregar
        </button>
       
      </div>
    </div>
  </div>
</div>

<!-- Modal para edicion de datos -->

<div class="modal fade" id="modalEdicion" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Actualizar datos</h4>
      </div>
      <div class="modal-body">
      		<label>Nombre</label>
        	<input type="text" name="" id="nombreu" class="form-control input-sm">
        	<label>Correo Electrónico</label>
        	<input type="text" name="" id="correou" class="form-control input-sm">
        	<label>Rol</label>
        	<input type="text" name="" id="rolu" class="form-control input-sm">
        	<label>Contraseña</label>
        	<input type="text" name="" id="contraseñau" class="form-control input-sm">
          <label>Confirmar Contraseña</label>
        	<input type="text" name="" id="rcontraseñau" class="form-control input-sm">
          <label>Aceptar Términos</label>
        	<input type="text" name="" id="terminosu" class="form-control input-sm">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" id="actualizadatos" data-dismiss="modal">Actualizar</button>
        
      </div>
    </div>
  </div>
</div>

</body>
</html>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tabla').load('componentes/tabla.php');
    $('#buscador').load('componentes/buscador.php');
	});
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#guardarnuevo').click(function(){
          nombre=$('#nombre').val();
          correo=$('#correo').val();
          rol=$('#rol').val();
          contraseña=$('#contraseña').val();
          rcontraseña=$('#rcontraseña').val();
          terminos=$('#terminos').val();
          id_usuario=$('#id_usuario').val();
          agregardatos(nombre,correo,rol,contraseña,rcontraseña,terminos,id_usuario);
        });



        $('#actualizadatos').click(function(){
          actualizaDatos();
        });

    });
</script>