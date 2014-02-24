function diagnosticos_verificar()
{
	var item = ['[name=diagnostico]'];
	for (var i = 0; i < item.length; i++)
		if (vacio($('#form_diagnosticos ' + item[i]).val()))
		{
			$('#form_diagnosticos ' + item[i]).focus();
			return false;
		}
	return true;
}

function diagnostico_nuevo() {
	$('#form_diagnosticos [name=diagnostico_nombre]').val('');
	if ($('#form_diagnosticos [name=diagnostico]').val() === "-100")
		$('#form_diagnosticos [name=diagnostico_nombre]').removeAttr('disabled');
	else
		$('#form_diagnosticos [name=diagnostico_nombre]').attr('disabled', 'disabled');

}

function diagnosticos_guardar() {
	if (!diagnosticos_verificar())
		return false;
	$('#form_diagnosticos [name=btn_guardar]').button('loading');
	var post = "id=" + $('[name=id]').val();
	post += "&diagnostico=" + $('#form_diagnosticos [name=diagnostico]').val();
	post += "&diagnostico_nombre=" + $('#form_diagnosticos [name=diagnostico_nombre]').val();
	var enlace = base_url + "pacientes/agregar_diagnostico";
	alert(enlace+';'+post);
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos) {
			$('#form_diagnosticos [name=btn_guardar]').button('reset');
			if (!$.isNumeric(datos) || datos < 1)
			{
				if (!$.isNumeric(datos) || datos == -2)
					$('#form_diagnosticos .modal-body').append(alerta('alert-danger', '<strong>El diagnostico ya se encuentra en nuestra base de datos</strong>. Seleccionelo de la lista he intente agregar de nuevo'));
				else
					$('#form_diagnosticos .modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#form_diagnosticos  .modal-body').append(alerta('alert-info', '<strong>Diagnostico asignado con exito.</strong>'));
				actualizar_tabla_diagnosticos();
				actualizar_diagnosticos();
				$('#form_diagnosticos [name=diagnostico_nombre]').val('');
				$('#form_diagnosticos [name=diagnostico_nombre]').attr('disabled', 'disabled');
			}
		},
		error: function() {
			$('#form_diagnosticos .modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#form_diagnosticos [name=btn_guardar]').button('reset');
		}
	});
}

function actualizar_tabla_diagnosticos()
{
	var post = 'id=' + $('[name=id]').val();
	var url, cadena;
	url = base_url + 'pacientes/get_diagnosticos_paciente';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#tabla_diagnosticos tbody').html('');
			for (var i = 0; i < datos.length; i++)
			{
				cadena = '<tr>';
				cadena += '<td>' + datos[i].diagnostico_nombre + '</td>';
				cadena += '<td> ';
				cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="diagnostico_eliminar(' + datos[i].diagnostico + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
				cadena += '</tr>';
				$('#tabla_diagnosticos tbody').append(cadena);
				if (!$('#tabla_diagnosticos tbody').is(':visible'))
					$('#tabla_diagnosticos caption').click();
			}
		},
		error: function()
		{
			$('#tabla_diagnosticos').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	actualizar_diagnostico_paciente();
	return true;
}

function diagnostico_eliminar(id) {
	if (!confirm('Esta seguro. ¿Desea eliminarla?'))
		return false;
	var post = "id=" + $('[name=id]').val();
	post += "&diagnostico=" + id;
	var url = base_url + 'pacientes/eliminar_diagnostico';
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
				actualizar_tabla_diagnosticos();
				$('#tabla_diagnosticos').before(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
			}
			else
			{
				$('#tabla_diagnosticos').before(alerta('alert-danger', '<strong>No se pudo eliminar el diagnostico.</strong>'));
			}
		},
		error: function()
		{
			$('#tabla_diagnosticos').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_diagnosticos()
{
	var url = base_url+'general/get1';
	var cadena = '<option>Diagnosticos</option>';
	var post = 'tabla=diagnosticos';
	offset = url;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			for (var i=0; i<datos.length; i++)
			{
				cadena += '<option value="'+datos[i].id+'">'+datos[i].nombre+'</option>';
			}
			cadena += '<option value="-100">+ Nuevo Diagnostico</option>';
			$('#form_diagnosticos [name=diagnostico]').html(cadena);
		},
		error: function()
		{
			$('#tabla_diagnosticos').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_diagnostico_paciente()
{
	var url = base_url+'pacientes/ver_diagnostico_paciente';
	var post = "id="+$('[name=id]').val();
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos)
		{
			$('#diagnostico').html(datos);
		},
		error: function() 
		{
			$('#row_citas_info').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function() {

	$('#form_diagnosticos').submit(function(e) {
		e.preventDefault();
		diagnosticos_guardar();
	});

	$('[name=diagnostico]').change(function() {
		diagnostico_nuevo();
	});
});