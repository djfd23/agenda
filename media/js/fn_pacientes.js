	var offset = 0;


function enlaces_paginacion()
{
	$('.pagination a').click(function(e){
		e.preventDefault();
		actualizar($(this).attr('href'));
	});
	
	$("tbody tr").click(function() {
		window.location.href = $(this).attr("href");
	});

}

function actualizar(i)
{
	$('#btn_buscar').button('loading');
	var post = 'buscar='+$('#buscar').val();
	post += '&limit='+$('#limit').val();
	var url, cadena;
	if (i == 0 || i == base_url+'pacientes/filtrar/')
		url = base_url+'pacientes/filtrar/0';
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
			$('#tabla_pacientes tbody').html('');
			$('.table-responsive h4').remove();
			$('.pagination').remove();
			for (var i=0; i<datos.datos.length; i++)
			{
					cadena = '<tr href="'+base_url+'pacientes/ver/'+datos.datos[i].id+'">';
				if(datos.datos[i].historia === null)
					cadena+= '<td align="center"></td>';
				else
					cadena+='<td align="center">'+ datos.datos[i].historia +'</td>';
				cadena+='<td>'+ datos.datos[i].nombre +' '+datos.datos[i].apellido+'</td>';
				cadena+='<td align="center">'+ datos.datos[i].fecha_nacimiento +'</td>';
				if(datos.datos[i].telefono2 === '')
					cadena+= '<td>'+datos.datos[i].telefono1+'</td>';
				else
					cadena+='<td>'+ datos.datos[i].telefono1 + ', '+datos.datos[i].telefono2 +'</td>';
				if(datos.datos[i].referido_nombre === null)
					cadena+= '<td></td>';
				else
					cadena+='<td>'+ datos.datos[i].referido_nombre +'</td>';
				cadena+='<td align="center">'+ datos.datos[i].status_nombre +'</td>';
				cadena+='</tr>';
				$('#tabla_pacientes tbody').append(cadena);
				if(!$('#tabla_pacientes tbody').is(':visible'))
					$('#tabla_pacientes caption').click();
			}
			$('.table-responsive').append(datos.paginacion);
			if(datos.total==0)
					$('.table-responsive').append('<h4>No se encontraron resultados para '+$('#buscar').val()+'</h4>');
			enlaces_paginacion();
			$('#btn_buscar').button('reset');
		},
		error: function()
		{
			$('#tabla_pacientes').before(alerta('alert-danger','<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
			$('#btn_buscar').button('reset');
		}
	});
	return true;
}

$(document).ready(function(){
	$('#form_buscar').submit(function(e){
		e.preventDefault();
		actualizar(0);
	});

	$('#limit').change(function(e){
		e.preventDefault();
		actualizar(0);
	});

	enlaces_paginacion();
});