	var offset = 0;


function enlaces_paginacion()
{
	$('.pagination a').click(function(e){
		e.preventDefault();
		actualizar($(this).attr('href'));
	});
	
	$("tbody>tr").click(function() {
		window.location.href = $(this).attr("href");
	});

}

function actualizar(i)
{
	$('#btn_buscar').button('loading');
	var post = 'buscar='+$('#buscar').val();
	post += '&limit='+$('#limit').val();
	var url, cadena;
	if (i == 0 || i == base_url+'pacientes/filtrar/'+referido+'/0')
		url = base_url+'pacientes/filtrar/'+referido+'/';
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
					cadena+= '<td></td>';
				else
					cadena+='<td>'+ datos.datos[i].historia +'</td>';
				cadena+='<td>'+ datos.datos[i].nombre +' '+datos.datos[i].apellido+'</td>';
				cadena+='<td>'+ datos.datos[i].f_nacimiento +'</td>';
				if(datos.datos[i].telefono2 === '')
					cadena+= '<td>'+datos.datos[i].telefono1+'</td>';
				else
					cadena+='<td>'+ datos.datos[i].telefono  +'</td>';
				cadena+='<td>'+ datos.datos[i].observaciones +'</td>';
				if (datos.datos[i].status == 1)
					cadena += '<td><span class="label label-success">Activo</span></td>';
				else if (datos.datos[i].status == 2)
					cadena += '<td><span class="label label-default">Inactivo</span></td>';
				else if (datos.datos[i].status == 4)
					cadena += '<td><span class="label label-danger">Cierre Definitivo</span></td>';
				else
					cadena += '<td><span class="label label-warning">Alta Temporal</span></td>';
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