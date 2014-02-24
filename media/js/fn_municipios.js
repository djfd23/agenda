var offset= 0;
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

function vacio(q)
{  
	for ( i = 0; i < q.length; i++ )
		if ( q.charAt(i) != " " )
			return false;
	return true;
}

function limpiar_form()
{
	var item = ['[name=id]', '[name=nombre]'];
	for( var i=0; i< item.length; i++)
		$(item[i]).val('');
}

function enlaces_paginacion()
{
	$('.pagination a').click(function(e){
		e.preventDefault();
		actualizar($(this).attr('href'));
	});
}

function verificar()
{
	var item = ['[name=nombre]'];
	for( var i=0; i< item.length; i++)
		if (vacio($(item[i]).val()))
		{
			$(item[i]).focus();
			return false;
		}
	return true;
}

function actualizar(i)
{
	$('#btn_buscar').button('loading');
	var post = 'buscar='+$('#buscar').val();
	post += '&limit='+$('#limit').val();
	post += '&estado='+$('#estado').val();
	var url;
	if (i == 0 || i == base_url+'municipios/filtrar/')
		url = base_url+'municipios/filtrar/0';
	else
		url = i;
	offset = url;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#tabla_municipios tbody').html('');
			$('.table-responsive h4').remove();
			$('.pagination').remove();
			for (var i=0; i<datos.datos.length; i++)
			{
				cadena='<tr>'+
					'<td>'+ datos.datos[i].id +'</td>'+
					'<td>'+ datos.datos[i].nombre +'</td>'+
					'<td><button class="btn btn-xs" onclick="get('+datos.datos[i].id+')">'+
					'<span class="glyphicon glyphicon-edit"></span></i></button>'+
					' <button class="btn btn-xs" onclick="eliminar('+datos.datos[i].id+')">'+
					'<span class="glyphicon glyphicon-minus-sign"></span></button></td>'+
					'</tr>';
				$('#tabla_municipios tbody').append(cadena);
				if(!$('#tabla_municipios tbody').is(':visible'))
					$('#tabla_municipios caption').click();
			}
			$('.table-responsive').append(datos.paginacion);
			if(datos.total==0)
					$('.table-responsive').append('<h4>No se encontraron resultados para '+$('#buscar').val()+'</h4>');
			enlaces_paginacion();
			$('#btn_buscar').button('reset');
		},
		error: function()
		{
			$('#tabla_municipios').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#btn_buscar').button('reset');
		}
	});
	return true;
}

function get(id)
{
	var url = base_url+'municipios/get';
	var post = "estado="+$('#estado').val();
	post += "&id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#myModal').modal('show');
			$('[name=id]').val(datos.id);
			$('[name=nombre]').val(datos.nombre);
		},
		error: function() 
		{
			$('#tabla_municipios').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function eliminar(id)
{
	var url = base_url+'municipios/get';
	var post = "estado="+$('#estado').val();
	post += "&id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			var msj = '<strong>¿Seguro quiere eliminar a '+datos.nombre+'?</strong> Recuerde que una vez eliminado no hay posibilidad de recuperar.<br>';
			msj += '<a href="#" data-dismiss="alert" aria-hidden="true"><strong>Cancelar</strong></a> o ';
			msj += '<a href="#" onclick="eliminar_p2('+datos.id+')">Aceptar</a>';
			$('#tabla_municipios').before(alerta2('alert-warning',msj,'del_'+datos.id));
		},
		error: function() 
		{
			$('#tabla_municipios').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function eliminar_p2(id){
	if(!confirm('Esta seguro. ¿Desea eliminarla?'))
		return false;
	var post = "estado="+$('#estado').val();
	post += "&id="+id;
	var url = base_url+'municipios/eliminar';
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
				actualizar(0);
				$('[name=del_'+id+']').remove();
				$('#tabla_municipios').before(alerta('alert-info','<strong>Eliminación realizada con exito.</strong>'));
			}
			else
			{
				$('[name=del_'+id+']').remove();
				$('#tabla_municipios').before(alerta('alert-danger','<strong>No se pudo eliminar el registro.</strong> Es posible que otros registro dependan de este y por seguridad no se elimina! Para mayor información comuniquese con los administradores del sistema.'));
			}
		},
		error: function()
		{
			$('[name=del_'+id+']').remove();
			$('#tabla_municipios').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function guardar(){
	if (!verificar()) return false;
	$('#btn_guardar').button('loading');
	var post = "nombre="+$('[name=nombre]').val();
	post += "&id="+$('[name=id]').val();
	post += "&estado="+$('#estado').val();
	var enlace;
	if($('[name=id]').val() == '')
		enlace = base_url +"municipios/agregar";
	else
		enlace = base_url +"municipios/editar";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos){
			$('#btn_guardar').button('reset');
			if(!$.isNumeric(datos) || datos<1)
			{
				if (datos== "-2")
					$('.modal-body').append(alerta('alert-danger','<strong>Ya existe otro registro con el mismo nombre.</strong>'));
				else
					$('.modal-body').append(alerta('alert-danger','<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('.modal-body').append(alerta('alert-info','<strong>Registro guardado con exito.</strong>'));
				actualizar(offset);
				$('#myModal').modal('hide');
			}
		},
		error: function(){
			$('.modal-body').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#btn_guardar').button('reset');
		}
	});
}

$(document).ready(function(){
	$('#form_guardar').submit(function(e){
		e.preventDefault();
		guardar();
	});

	$('#form_buscar').submit(function(e){
		e.preventDefault();
		actualizar(0);
	});

	$('#limit').change(function(e){
		e.preventDefault();
		actualizar(0);
	});
	$('#estado').change(function(e){
		if($('#estado').val()==='0')
		{
			$('#tabla_municipios tbody').html('');
			$('.table-responsive h4').remove();
			$('.pagination').remove();
			return false;			
		}
		e.preventDefault();
		actualizar(0);
	});
	
	$('#myModal').on('hidden.bs.modal', function (){
		limpiar_form();
		$('#myModal .alert').remove();
	});
	$('#myModal').on('shown.bs.modal', function (){
		$('[name=nombre]').focus();
	});
});