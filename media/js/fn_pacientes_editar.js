function paciente_filtrarTeclas()
{
	var item =
	['[name=l_nacimiento]','[name=direccion]','[name=observaciones]'];
	var item2 =
	['[name=nombre]','[name=apellido]'];
	for( var i=0; i< item.length; i++){
		$('#form_identificacion '+item[i]).keypress(function(){
			return soloPermitidos(event);
		});
	}
	for( var i=0; i< item2.length; i++){
		$('#form_identificacion '+item2[i]).keypress(function(){
			return soloLetras(event);
		});
	}
}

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

function paciente_verificar()
{
	var item = ['[name=nombre]','[name=apellido]','[name=sexo]','[name=f_nacimiento]','[name=l_nacimiento]',
		'[name=telefono1]','[name=direccion]','[name=estado]','[name=municipio]','[name=parroquia]'];
	for( var i=0; i< item.length; i++)
		if (vacio($(item[i]).val()))
		{
			$('#form_identificacion '+item[i]).focus();
			return false;
		}
	//si hay un numero de historia exigimos que indique la fecha de ingreso a mds
	if (!vacio($('#form_identificacion [name=historia]').val()) && vacio($('#form_identificacion [name=f_ingreso]').val()))
	{
		$('#form_identificacion [name=f_ingreso]').focus();
		return false;
	}	
	//si hay una fecha de ingreso exigimos un numero de historia
	if (!vacio($('#form_identificacion [name=f_ingreso]').val()) && vacio($('#form_identificacion [name=historia]').val()))
	{
		$('#form_identificacion [name=historia]').focus();
		return false;
	}	
		
	return true;
}

function paciente_guardar(){
	if (!paciente_verificar()) return false;
	$('#form_identificacion [name=btn_guardar]').button('loading');
	var post = "nombre="+$('#form_identificacion [name=nombre]').val();
	post += "&apellido="+$('#form_identificacion [name=apellido]').val();
	post += "&sexo="+$('#form_identificacion [name=sexo]').val();
	post += "&f_nacimiento="+$('#form_identificacion [name=f_nacimiento]').val();
	post += "&l_nacimiento="+$('#form_identificacion [name=l_nacimiento]').val();
	post += "&telefono1="+$('#form_identificacion [name=telefono1]').val();
	post += "&telefono2="+$('#form_identificacion [name=telefono2]').val();
	post += "&direccion="+$('#form_identificacion [name=direccion]').val();
	post += "&estado="+$('#form_identificacion [name=estado]').val();
	post += "&municipio="+$('#form_identificacion [name=municipio]').val();
	post += "&parroquia="+$('#form_identificacion [name=parroquia]').val();
	post += "&observaciones="+$('#form_identificacion [name=observaciones]').val();
	post += "&referido="+$('#form_identificacion [name=referido]').val();
	post += "&historia="+$('#form_identificacion [name=historia]').val();
	post += "&f_ingreso="+$('#form_identificacion [name=f_ingreso]').val();
	post += "&status="+$('#form_identificacion [name=status]').val();
	post += "&id="+$('#form_identificacion [name=id]').val();
	var enlace = base_url +"pacientes/editar";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos){
			$('#form_identificacion [name=btn_guardar]').button('reset');
			if(!$.isNumeric(datos) || datos<1)
			{
				$('#form_identificacion .modal-body').append(alerta('alert-danger','<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#form_identificacion .modal-body').append(alerta('alert-info','<strong>Paciente guardado con exito.</strong>'));
				actualizar_info_paciente($('#form_identificacion [name=id]').val());
			}
		},
		error: function(){
			$('#form_identificacion .modal-body').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#form_identificacion [name=btn_guardar]').button('reset');
		}
	});
}

function actualizar_municipios(estado,municipio)
{
	$('#form_identificacion [name=municipio]').html('<option value="">Municipios</option>');
	$('#form_identificacion [name=parroquia]').html('<option value="">Parroquias</option>');
	if(municipio!== '' && $('#form_identificacion [name=estado]').val()==='')
		return false;
	var post = 'estado='+estado;
	var url = base_url+'municipios/get';
	var cadena;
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
			$('#form_identificacion [name=municipio]').append(cadena);
			$('#form_identificacion [name=municipio]').val(municipio);
		},
		error: function()
		{
			$('#form_identificacion .modal-body').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_parroquias(estado,municipio,parroquia)
{
	$('#form_identificacion [name=parroquia]').html('<option value="">Parroquias</option>');
	if(parroquia <1 && $('#form_identificacion [name=municipio]').val()==='')
		return false;
	var post = 'estado='+estado;
	
	post += '&municipio='+municipio;
	var url = base_url+'parroquias/get';
	var cadena;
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
			$('#form_identificacion [name=parroquia]').append(cadena);
			$('#form_identificacion [name=parroquia]').val(parroquia);
		},
		error: function()
		{
			$('#form_identificacion .modal-body').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function paciente_get(id)
{
	var url = base_url+'pacientes/get';
	var post = "id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos)
		{
			$('#editar_identificacion').modal('show');
			$('#form_identificacion [name=id]').val(datos.id);
			$('#form_identificacion [name=historia]').val(datos.historia);
			$('#form_identificacion [name=f_ingreso]').val(datos.fecha_ingreso);
			$('#form_identificacion [name=status]').val(datos.status);
			$('#form_identificacion [name=nombre]').val(datos.nombre);
			$('#form_identificacion [name=apellido]').val(datos.apellido);
			$('#form_identificacion [name=sexo]').val(datos.sexo);
			$('#form_identificacion [name=f_nacimiento]').val(datos.fecha_nacimiento);
			$('#form_identificacion [name=l_nacimiento]').val(datos.lugar_nacimiento);
			$('#form_identificacion [name=telefono1]').val(datos.telefono1);
			$('#form_identificacion [name=telefono2]').val(datos.telefono2);
			$('#form_identificacion [name=direccion]').val(datos.direccion);
			$('#form_identificacion [name=estado]').val(datos.estado);
			actualizar_parroquias(datos.estado,datos.municipio,datos.parroquia);
			actualizar_municipios(datos.estado,datos.municipio);
			$('#form_identificacion [name=observaciones]').html(datos.observaciones);
			$('#form_identificacion [name=referido]').val(datos.referido);
		},
		error: function() 
		{
			$('#row_citas_info').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_info_paciente(id)
{
	var url = base_url+'pacientes/ver_info_paciente';
	var post = "id="+id;
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos)
		{
			$('#identificacion').html(datos);
		},
		error: function() 
		{
			$('#row_citas_info').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function(){
	paciente_filtrarTeclas();
	$(".numeric").numeric();
	$(".integer").numeric(false, function() { alert("Integers only"); this.value = ""; this.focus(); });
	$(".positive").numeric({ negative: false }, function() { alert("No negative values"); this.value = ""; this.focus(); });
	$(".positive-integer").numeric({ decimal: true, negative: false }, function() { alert("Positive integers only"); this.value = ""; this.focus(); });
	
	$('#form_identificacion').submit(function(e){
		e.preventDefault();
		paciente_guardar();
	});

	$('#form_identificacion [name=estado]').change(function(e){
		actualizar_municipios($('[name=estado]').val(),'');
	});

	$('#form_identificacion [name=municipio]').change(function(e){
		actualizar_parroquias($('[name=estado]').val(),$('[name=municipio]').val(),'');
	});

	$('#form_identificacion [name=f_nacimiento]').datetimepicker({
		pickTime: false,
		language: 'es'
	});

	$('#form_identificacion [name=f_ingreso]').datetimepicker({
		pickTime: false,
		language: 'es'
	});

	$.mask.definitions[',']='[24]';
	$.mask.definitions[';']='[1-9]';
	$('.phone').mask('0,9;-9999999');
	$('#form_identificacion [name=f_nacimiento]').mask('99-99-9999');
	$('#form_identificacion [name=f_ingreso]').mask('99-99-9999');
	
	$('#editar_identificacion').on('shown.bs.modal', function (){
		paciente_get($('[name=id]').val());
	});

});