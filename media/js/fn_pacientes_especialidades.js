function especialidades_verificar()
{
	var item = ['[name=especialidad]', '[name=status]'];
	for (var i = 0; i < item.length; i++)
		if (vacio($('#form_especialidades ' + item[i]).val()))
		{
			$('#form_especialidades ' + item[i]).focus();
			return false;
		}
	return true;
}

function especialidades_guardar() {
	if (!especialidades_verificar())
		return false;
	$('#form_especialidades [name=btn_guardar]').button('loading');
	var post = "id=" + $('[name=id]').val();
	post += "&especialidad=" + $('#form_especialidades [name=especialidad]').val();
	post += "&status=" + $('#form_especialidades [name=status]').val();
	var enlace = base_url + "pacientes/agregar_especialidad";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos) {
			$('#form_especialidades [name=btn_guardar]').button('reset');
			if (!$.isNumeric(datos) || datos < 1)
			{
				$('#form_especialidades .modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#form_especialidades  .modal-body').append(alerta('alert-info', '<strong>Especialidad asignada con exito.</strong>'));
				actualizar_tabla_especialidades();
			}
		},
		error: function() {
			$('#form_especialidades .modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#form_especialidades [name=btn_guardar]').button('reset');
		}
	});
}

function actualizar_tabla_especialidades()
{
	var post = 'id=' + $('[name=id]').val();
	var url, cadena;
	url = base_url + 'pacientes/get_especialidades_paciente';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#tabla_especialidades tbody').html('');
			for (var i = 0; i < datos.length; i++)
			{
				cadena = '<tr>';
				cadena += '<td>' + datos[i].especialidad_nombre + '</td>';
				cadena += '<td>' + datos[i].status_nombre + '</td>';
				cadena += '<td> ';
				cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="especialidad_eliminar(' + datos[i].especialidad + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
				cadena += '</tr>';
				$('#tabla_especialidades tbody').append(cadena);
				if (!$('#tabla_especialidades tbody').is(':visible'))
					$('#tabla_especialidades caption').click();
			}
		},
		error: function()
		{
			$('#tabla_especialidades').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	actualizar_diagnostico_paciente();
	return true;
}

function especialidad_eliminar(id) {
	if (!confirm('Esta seguro. ¿Desea eliminarla?'))
		return false;
	var post = "id=" + $('[name=id]').val();
	post += "&especialidad=" + id;
	var url = base_url + 'pacientes/eliminar_especialidad';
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
				actualizar_tabla_especialidades();
				$('#tabla_especialidades').before(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
			}
			else
			{
				$('#tabla_especialidades').before(alerta('alert-danger', '<strong>No se pudo eliminar la especialidad.</strong>'));
			}
		},
		error: function()
		{
			$('#tabla_especialidades').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function() {

	$('#form_especialidades').submit(function(e) {
		e.preventDefault();
		especialidades_guardar();
	});


});