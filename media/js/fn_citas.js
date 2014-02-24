function alerta(clase, mensaje)
{
	var msj = '<div class="alert '+clase+' alert-dismissable">'+
		'<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>'+
		mensaje+'</div>';
	return msj;
}

function alerta2(clase, mensaje,id)
{
	var msj = '<div class="alert '+clase+' alert-dismissable" name="'+id+'">'+
		'<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>'+
		mensaje+'</div>';
	return msj;
}

function citas_limpiar_form()
{
	var item = ['[name=motivo]','[name=observaciones]'];
	for( var i=0; i< item.length; i++)
		$(''+item[i]).val('');
//	$('#tabla_citas_especialista tbody').html('');
}


function citas_verificar()
{
	var item = ['[name=fecha]','[name=especialista]','[name=motivo]'];
	for( var i=0; i< item.length; i++)
		if (vacio($(''+item[i]).val()))
		{
			$(item[i]).focus();
			return false;
		}
	return true;
}

function citas_especialista_actualizar()
{
	if( $('[name=especialista]').val()==='' || $('[name=fecha]').val()==='')
	{
		$('#tabla_citas_especialista tbody').html('');
		return false;
	}
	var post = 'especialista='+$('[name=especialista]').val();
	post += '&fecha='+$('[name=fecha]').val();
	var url, cadena;
	url = base_url+'citas/citas_especialistas';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#tabla_citas_especialista tbody').html('');
			for (var i=0; i<datos.length; i++)
			{
				cadena = '<tr>';
				if(datos[i].turno !== null)
					cadena += '<td align="center">'+ datos[i].turno +'</td>';
				else
					cadena += '<td></td>';
				if(datos[i].historia !== null)
					cadena += '<td align="center">'+ datos[i].historia +'</td>';
				else
					cadena += '<td></td>';
				cadena+='<td>'+ datos[i].paciente_nombre +'</td>'+
					'<td>'+ datos[i].motivo_nombre +'</td>';
				cadena += '<td>'+ datos[i].referido_nombre +'</td>';
				
				if(datos[i].turno > 0 && datos[i].status == 1)
					cadena += '<td>En Espera</td>';
				else
					cadena += '<td>'+ datos[i].status_nombre +'</td>';
				cadena += '<td> ';
				if(datos[i].turno===null && datos[i].fecha === $('[name=hoy]').val())
					cadena += '<button type="button" class="btn btn-xs" onclick="citas_asignar_turno('+datos[i].id+');"><span class="glyphicon glyphicon-tag"></span></button>';
				cadena += ' <button type="button" class="btn btn-xs" onclick="citas_get('+datos[i].id+');"><span class="glyphicon glyphicon-edit"></span></button>';
				cadena += ' <button type="button" class="btn btn-xs  btn-danger" onclick="citas_eliminar('+datos[i].id+');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
				cadena += '</tr>';
				$('#tabla_citas_especialista tbody').append(cadena);
				if(!$('#tabla_citas_especialista tbody').is(':visible'))
					$('#tabla_citas_especialista caption').click();
			}
		},
		error: function()
		{
			$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function citas_get(id)
{
	var url = base_url+'citas/get';
	var post = "id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#modal_cita_editar').modal('show');
			$('#form_cita_editar [name=id_cita]').val(datos.id);
			$('#form_cita_editar [name=fecha]').val(datos.fecha);
			$('#form_cita_editar [name=especialista]').val(datos.especialista);
			$('#form_cita_editar [name=motivo]').val(datos.motivo);
			$('#form_cita_editar [name=status]').val(datos.status);
			$('#form_cita_editar [name=turno]').val(datos.turno);
			$('#form_cita_editar [name=observaciones]').val(datos.observaciones);
		},
		error: function() 
		{
			$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function citas_asignar_turno(id)
{
	if(!confirm('¿Seguro Desea Asignar el siguiente turno?'))
		return false;
	var url = base_url+'citas/asignar_turno';
	var post = "id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			if (datos !== 1)
				$('#tabla_citas_especialista').before(alerta('alert-warning','<strong>No se pudo asignar el turno, recuerde que solo puede asignar el turno el mismo día de la consulta.</strong>'));
			else
				citas_especialista_actualizar();
		},
		error: function() 
		{
			$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function citas_eliminar(id)
{
	var url = base_url+'citas/get';
	var post = "id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			var msj = '<strong>¿Seguro quiere eliminar la cita de fecha '+datos.fecha+' con el especialista '+datos.especialista_nombre+'?</strong> Recuerde que una vez eliminado no hay posibilidad de recuperar.<br>';
			msj += '<a href="#" data-dismiss="alert" aria-hidden="true"><strong>Cancelar</strong></a> o ';
			msj += '<a href="#" onclick="citas_eliminar_p2('+datos.id+')">Aceptar</a>';
			$('#tabla_citas_especialista').before(alerta2('alert-warning',msj,'del_'+datos.id));
		},
		error: function() 
		{
			$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function citas_eliminar_p2(id){
	if(!confirm('Esta seguro. ¿Desea eliminarla?'))
		return false;
	var post = "id="+id;
	var url = base_url+'citas/eliminar';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			if (datos == 1)
			{
				citas_especialista_actualizar();
				$('[name=del_'+id+']').remove();
				$('#tabla_citas_especialista').before(alerta('alert-info','<strong>Eliminación realizada con exito.</strong>'));
			}
			else
			{
				$('[name=del_'+id+']').remove();
				$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>No se pudo eliminar la cita.</strong> Solo los administradores pueden eliminar citas.'));
			}
		},
		error: function()
		{
			$('[name=del_'+id+']').remove();
			$('#tabla_citas_especialista').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function citas_editar_guardar(){
	$('#form_cita_editar [name=btn_guardar]').button('loading');
	var post = "id="+$('#form_cita_editar [name=id_cita]').val();
	post += "&observaciones="+$('#form_cita_editar [name=observaciones]').val();
	var enlace = base_url +"citas/editar";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos){
			$('#form_cita_editar [name=btn_guardar]').button('reset');
			if(!$.isNumeric(datos) || datos<1)
			{
				if (datos== "-2")
					$('#modal_cita_editar .modal-body').append(alerta('alert-danger','<strong>Ya tiene otra cita con el mismo especialista en la fecha.</strong>'));
				else
					$('#modal_cita_editar .modal-body').append(alerta('alert-danger','<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#modal_cita_editar .modal-body').append(alerta('alert-info','<strong>Cita guardado con exito.</strong>'));
				$('#modal_cita_editar').modal('hide');
			}
		},
		error: function(){
			$('#modal_cita_editar .modal-body').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#form_cita_editar [name=btn_guardar]').button('reset');
		}
	});
}

$(document).ready(function(){
	$('#form_cita_editar').submit(function(e){
		e.preventDefault();
		citas_editar_guardar();
	});

	$('#form_buscar').submit(function(){
		citas_especialista_actualizar();
	});

	$('[name=especialista]').change(function(){
		citas_especialista_actualizar();
	});

	$('[name=fecha]').change(function(){
		citas_especialista_actualizar();
	});

	
	$('#modal_cita_editar ').on('hidden.bs.modal', function (){
		citas_limpiar_form();
		$('#modal_cita_editar .alert').remove();
	});


	$('[name=fecha]').datetimepicker({
		pickTime: false,
		language: 'es'
	});

	$('[name=fecha]').mask('99-99-9999');

});