

function agregardatos(nombre,correo,rol,contraseña,rcontraseña,terminos,id_usuario){

	cadena="nombre=" + nombre + 
			"&correo=" + correo +
			"&rol=" + rol +
			"&contraseña=" + contraseña +
			"&rcontraseña=" + rcontraseña +
			"&terminos=" + terminos +
			"&id_usuario=" + id_usuario;

	$.ajax({
		type:"POST",
		url:"php/agregarDatos.php",
		data:cadena,
		success:function(r){
			if(r==1){
				$('#tabla').load('componentes/tabla.php');
				 $('#buscador').load('componentes/buscador.php');
				alertify.success("agregado con exito :)");
			}else{
				alertify.error("Fallo el servidor :(");
			}
		}
	});

}

function agregaform(datos){

	d=datos.split('||');

	$('#nombreu').val(d[0]);
	$('#correou').val(d[1]);
	$('#rolu').val(d[2]);
	$('#contraseñau').val(d[3]);
	$('#rcontraseñau').val(d[4]);
	$('#terminosu').val(d[5]);
	$('#id_uruariou').val(d[6]);
	
}

function actualizaDatos(){


	nombre=$('#nombreu').val();
	correo=$('#correou').val();
	rol=$('#rolu').val();
	contraseña=$('#contraseñau').val();
	rcontraseña=$('#rcontraseñau').val();
	terminos=$('#terminosu').val();
	id_usuario=$('#id_usuariou').val();

	cadena= "nombre=" + nombre +
			"&correo=" + correo + 
			"&rol=" + rol +
			"&contraseña=" + contraseña +
			"&rcontraseña=" + rcontraseña +
			"&terminos=" + terminos +
			"&id_usuario=" + id_usuario;

	$.ajax({
		type:"POST",
		url:"php/actualizaDatos.php",
		data:cadena,
		success:function(r){
			
			if(r==1){
				$('#tabla').load('componentes/tabla.php');
				alertify.success("Actualizado con exito :)");
			}else{
				alertify.error("Fallo el servidor :(");
			}
		}
	});

}

function preguntarSiNo(id_usuario){
	alertify.confirm('Eliminar Datos', '¿Esta seguro de eliminar este registro?', 
					function(){ eliminarDatos(id_usuario) }
                , function(){ alertify.error('Se cancelo')});
}

function eliminarDatos(id_usuario){

	cadena="id_usuario=" + id_usuario;

		$.ajax({
			type:"POST",
			url:"php/eliminarDatos.php",
			data:cadena,
			success:function(r){
				if(r==1){
					$('#tabla').load('componentes/tabla.php');
					alertify.success("Eliminado con exito!");
				}else{
					alertify.error("Fallo el servidor :(");
				}
			}
		});
}