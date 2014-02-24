function filtrarTeclas()
{
	var item =
					['[name=l_nacimiento]', '[name=direccion]', '[name=observaciones]'];
	var item2 =
					['[name=nombre]', '[name=apellido]'];
	for (var i = 0; i < item.length; i++) {
		$(item[i]).keypress(function() {
			return soloPermitidos(event);
		});
	}
	for (var i = 0; i < item2.length; i++) {
		$(item2[i]).keypress(function() {
			return soloLetras(event);
		});
	}
}

function alerta(clase, mensaje)
{
	var msj = '<div class="alert ' + clase + ' alert-dismissable">' +
					'<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>' +
					mensaje + '</div>';
	return msj;
}

function alerta2(clase, mensaje, id)
{
	var msj = '<div class="alert ' + clase + ' alert-dismissable" name="' + id + '">' +
					'<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>' +
					mensaje + '</div>';
	return msj;
}

function verificar()
{
	var item = ['[name=status]', '[name=nombre]', '[name=apellido]', '[name=sexo]', '[name=f_nacimiento]', '[name=l_nacimiento]',
		'[name=telefono1]', '[name=direccion]', '[name=estado]', '[name=municipio]', '[name=parroquia]'];
	for (var i = 0; i < item.length; i++)
		if (vacio($(item[i]).val()))
		{
			$(item[i]).focus();
			return false;
		}
	//si hay un numero de historia exigimos que indique la fecha de ingreso a mds
	if (!vacio($('[name=historia]').val()) && vacio($('[name=f_ingreso]').val()))
	{
		$('[name=f_ingreso]').focus();
		return false;
	}
	//si hay una fecha de ingreso exigimos un numero de historia
	if (!vacio($('[name=f_ingreso]').val()) && vacio($('[name=historia]').val()))
	{
		$('[name=historia]').focus();
		return false;
	}

	return true;
}

function guardar() {
	if (!verificar())
		return false;
	$('#btn_guardar').button('loading');
	var post = "nombre=" + $('[name=nombre]').val();
	post += "&apellido=" + $('[name=apellido]').val();
	post += "&sexo=" + $('[name=sexo]').val();
	post += "&f_nacimiento=" + $('[name=f_nacimiento]').val();
	post += "&l_nacimiento=" + $('[name=l_nacimiento]').val();
	post += "&telefono1=" + $('[name=telefono1]').val();
	post += "&telefono2=" + $('[name=telefono2]').val();
	post += "&direccion=" + $('[name=direccion]').val();
	post += "&estado=" + $('[name=estado]').val();
	post += "&municipio=" + $('[name=municipio]').val();
	post += "&parroquia=" + $('[name=parroquia]').val();
	post += "&observaciones=" + $('[name=observaciones]').val();
	post += "&referido=" + $('[name=referido]').val();
	post += "&historia=" + $('[name=historia]').val();
	post += "&f_ingreso=" + $('[name=f_ingreso]').val();
	post += "&status=" + $('[name=status]').val();
	var enlace = base_url + "pacientes/agregar";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos) {
//			alert(datos);
			$('#btn_guardar').button('reset');
			if (!$.isNumeric(datos) || datos < 1)
			{
				$('#form_identificacion .modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#form_identificacion .modal-body').append(alerta('alert-info', '<strong>Paciente registrado con exito.</strong>'));
				parent.location = base_url + 'pacientes/ver/' + datos;
			}
		},
		error: function() {
			$('#form_identificacion .modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#btn_guardar').button('reset');
		}
	});
}

function actualizar_municipios()
{
	$('[name=municipio]').html('<option value="">Municipios</option>');
	$('[name=parroquia]').html('<option value="">Parroquias</option>');
	if ($('[name=estado]').val() === '')
		return false;
	var post = 'estado=' + $('[name=estado]').val();
	var url = base_url + 'municipios/get';
	var cadena;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			for (var i = 0; i < datos.length; i++)
			{
				cadena += '<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>';
			}
			$('[name=municipio]').append(cadena);
		},
		error: function()
		{
			$('#form_identificacion .modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_parroquias()
{
	$('[name=parroquia]').html('<option value="">Parroquias</option>');
	if ($('[name=municipio]').val() === '')
		return false;
	var post = 'estado=' + $('[name=estado]').val();
	post += '&municipio=' + $('[name=municipio]').val();
	var url = base_url + 'parroquias/get';
	var cadena;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			for (var i = 0; i < datos.length; i++)
			{
				cadena += '<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>';
			}
			$('[name=parroquia]').append(cadena);
		},
		error: function()
		{
			$('#form_identificacion .modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function() {
	filtrarTeclas();
	$(".numeric").numeric();
	$(".integer").numeric(false, function() {
		alert("Integers only");
		this.value = "";
		this.focus();
	});
	$(".positive").numeric({negative: false}, function() {
		alert("No negative values");
		this.value = "";
		this.focus();
	});
	$(".positive-integer").numeric({decimal: true, negative: false}, function() {
		alert("Positive integers only");
		this.value = "";
		this.focus();
	});

	$('#form_identificacion').submit(function(e) {
		e.preventDefault();
		guardar();
	});

	$('[name=estado]').change(function(e) {
		actualizar_municipios();
	});

	$('[name=municipio]').change(function(e) {
		actualizar_parroquias();
	});

	$('[name=f_nacimiento]').datetimepicker({
		pickTime: false,
		language: 'es'
	});

	$('[name=f_ingreso]').datetimepicker({
		pickTime: false,
		language: 'es'
	});

	$.mask.definitions[','] = '[24]';
	$.mask.definitions[';'] = '[1-9]';
	$('.phone').mask('0,9;-9999999');
	$('[name=f_nacimiento]').mask('99-99-9999');
	$('[name=f_ingreso]').mask('99-99-9999');
});