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


function verificar()
{
	var item = ['[name=historia]','[name=f_nacimiento]','[name=nombre]','[name=apellido]','[name=sexo]','[name=f_nacimiento]','[name=l_nacimiento]',
		'[name=telefono1]','[name=direccion]','[name=estado]','[name=municipio]','[name=parroquia]','[name=status]'];
	for( var i=0; i< item.length; i++)
		if (vacio($(item[i]).val()))
		{
			$(item[i]).focus();
			return false;
		}
	return true;
}

function guardar(){
	if (!verificar()) return false;
	$('#btn_guardar').button('loading');
	var post = "historia="+$('[name=historia]').val();
	post += "&f_ingreso="+$('[name=f_ingreso]').val();
	post += "&nombre="+$('[name=nombre]').val();
	post += "&apellido="+$('[name=apellido]').val();
	post += "&sexo="+$('[name=sexo]').val();
	post += "&f_nacimiento="+$('[name=f_nacimiento]').val();
	post += "&l_nacimiento="+$('[name=l_nacimiento]').val();
	post += "&telefono1="+$('[name=telefono1]').val();
	post += "&telefono2="+$('[name=telefono2]').val();
	post += "&direccion="+$('[name=direccion]').val();
	post += "&estado="+$('[name=estado]').val();
	post += "&municipio="+$('[name=municipio]').val();
	post += "&parroquia="+$('[name=parroquia]').val();
	post += "&observaciones="+$('[name=observaciones]').val();
	post += "&referido="+$('[name=referido]').val();
	post += "&status="+$('[name=status]').val();
	var enlace = base_url +"pacientes/agregar1";
	$.ajax({
		url: enlace,
		data: post,
		processData: 'false',
		type: "POST",
		success: function(datos){
			alert(datos);
			$('#btn_guardar').button('reset');
			if(!$.isNumeric(datos) || datos<1)
			{
				$('#form_pacientes').append(alerta('alert-danger','<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
				return false;
			}
			else
			{
				$('#form_pacientes').append(alerta('alert-info','<strong>Paciente registrado con exito.</strong>'));
				parent.location = base_url+'pacientes/ver/'+datos;
			}
		},
		error: function(){
			$('#form_pacientes').append(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#btn_guardar').button('reset');
		}
	});
}

function actualizar_municipios()
{
	$('[name=municipio]').html('<option value="">Municipios</option>');
	$('[name=parroquia]').html('<option value="">Parroquias</option>');
	if($('[name=estado]').val()==='')
		return false;
	var post = 'estado='+$('[name=estado]').val();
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
			$('[name=municipio]').append(cadena);
		},
		error: function()
		{
			$('#form_pacientes').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}

function actualizar_parroquias()
{
	$('[name=parroquia]').html('<option value="">Parroquias</option>');
	if($('[name=municipio]').val()==='')
		return false;
	var post = 'estado='+$('[name=estado]').val();
	post += '&municipio='+$('[name=municipio]').val();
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
			$('[name=parroquia]').append(cadena);
		},
		error: function()
		{
			$('#form_pacientes').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
		}
	});
	return true;
}


$(document).ready(function(){
	$('#form_pacientes').submit(function(e){
		e.preventDefault();
		guardar();
	});

	$('[name=estado]').change(function(e){
		actualizar_municipios();
	});

	$('[name=municipio]').change(function(e){
		actualizar_parroquias();
	});

});