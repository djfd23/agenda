var f_esp = '#form_especialidades ';
var t_esp = '#tabla_especialidades ';
var i_esp = '#info_especialidades ';


function especialidades_guardar() {
	$(f_esp+':submit').button('loading');
	$.ajax({
		url: base_url + "pacientes/agregar_especialidad",
		data: $(f_esp).serialize(),
		processData: 'false',
		type: "POST",
		success: function(datos) {
			$(f_esp+':submit').button('reset');
			if (!$.isNumeric(datos) || datos < 1)
			{
				$(i_esp).append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$(i_esp).append(alerta('alert-info', '<strong>Especialidad asignada con exito.</strong>'));
				actualizar_tabla_especialidades();
			}
		},
		error: function() {
			$(i_esp).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$(f_esp+':submit').button('reset');
		}
	});
}

function actualizar_tabla_especialidades()
{
	var post = 'id=' + $(f_esp+'[name=paciente]').val();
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
			$(t_esp+'tbody').html('');
			for (var i = 0; i < datos.length; i++)
			{
				cadena = '<tr>';
				cadena += '<td>' + datos[i].especialidad_nombre + '</td>';
				cadena += '<td>' + datos[i].status_nombre + '</td>';
				cadena += '<td>' + datos[i].f_status + '</td>';
				cadena += '<td> ';
				cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="especialidad_eliminar(' + datos[i].especialidad + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
				cadena += '</tr>';
				$(t_esp+'tbody').append(cadena);
				if (!$(t_esp+'tbody').is(':visible'))
					$(t_esp+'caption').click();
			}
		},
		error: function()
		{
			$(i_esp).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function especialidad_eliminar(id) {
	if (!confirm('Esta seguro. ¿Desea eliminarla?'))
		return false;
	var post = "id=" + $(f_esp+'[name=paciente]').val();
	post += "&especialidad=" + id;
	$.ajax({
		url: base_url + 'pacientes/eliminar_especialidad',
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			if (datos == 1)
			{
				actualizar_tabla_especialidades();
				$(i_esp).append(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
			}
			else
			{
				$(i_esp).append(alerta('alert-danger', '<strong>No se pudo eliminar la especialidad.</strong>'));
			}
		},
		error: function()
		{
			$(i_esp).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function() {
	$(f_esp).submit(function(e) {
		e.preventDefault();
		especialidades_guardar();
	});
});