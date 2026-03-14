
function get_total_citas(){
   var post = "fecha_inicio="+$('[name=fecha_inicio]').val();
  post += "&fecha_fin="+$('[name=fecha_fin]').val();
  var url = base_url+'estadisticas/get_total_citas';

//alert(post+" "+url);
    $.ajax({
        url: url,
        data: post,
        processData: 'false',
		dataType: 'json',
        type: "POST",
        success: function(datos) {
			//alert(datos);
			$('#total_citas').html(datos);	
        },
        error: function() {alert('Se ha producido un error');}
    });
    return true;
}

function get_total_pacientes(){
   var post = "fecha_inicio="+$('[name=fecha_inicio]').val();
  post += "&fecha_fin="+$('[name=fecha_fin]').val();
  var url = base_url+'estadisticas/get_total_pacientes';

//alert(post+" "+url);
    $.ajax({
        url: url,
        data: post,
        processData: 'false',
		dataType: 'json',
        type: "POST",
        success: function(datos) {
			//alert(datos);
			$('#total_pacientes').html(datos);	
        },
        error: function() {alert('Se ha producido un error');}
    });
    return true;
}

function get_total_general_status() {
	var post = "fecha_inicio=" + $('[name=fecha_inicio]').val();
	post += "&fecha_fin=" + $('[name=fecha_fin]').val();
	var url = base_url + 'estadisticas/get_total_general_status';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos) {
			$('#tabla_total_general_status tbody').html('');
			for (var i = 0; i < datos.length; i++) {
				if(!$.isNumeric(datos[i].total))
					total=0;
				else
					total=datos[i].total;
				cadena = '<tr>' +
								'<td class="centrado">' + datos[i].nombre_status + '</td>' +
								'<td class="centrado"> <span class="label label-default" style="font-size:15px;">' + total + '</span></td>' +
								'</tr>';
				$('#tabla_total_general_status tbody').append(cadena);
				if (!$('#tabla_total_general_status tbody').is(':visible')) {
					$('#tabla_total_general_status caption').click();
				}
			}
		},
		error: function() {
			alert('Se ha producido un error');
		}
	});
	return true;
}

function get_total_general_motivo() {
	var post = "fecha_inicio=" + $('[name=fecha_inicio]').val();
	post += "&fecha_fin=" + $('[name=fecha_fin]').val();
	var url = base_url + 'estadisticas/get_total_general_motivo';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos) {
			$('#tabla_total_general_motivo tbody').html('');
			for (var i = 0; i < datos.length; i++) {
				if(!$.isNumeric(datos[i].total))
					total=0;
				else
					total=datos[i].total;
				cadena = '<tr>' +
								'<td class="centrado">' + datos[i].nombre_motivo + '</td>' +
								'<td class="centrado"> <span class="label label-default" style="font-size:15px;">' + total + '</span></td>' +
								'</tr>';
				$('#tabla_total_general_motivo tbody').append(cadena);
				if (!$('#tabla_total_general_motivo tbody').is(':visible')) {
					$('#tabla_total_general_motivo caption').click();
				}
			}
		},
		error: function() {
			alert('Se ha producido un error');
		}
	});
	return true;
}

function get_total_general_motivo_status() {
	var post = "fecha_inicio=" + $('[name=fecha_inicio]').val();
	post += "&fecha_fin=" + $('[name=fecha_fin]').val();
	var url = base_url + 'estadisticas/get_total_general_motivo_status';
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos) {
			$('#tabla_total_general_motivo_status tbody').html('');
			for (var i = 0; i < datos.length; i++) {
				if(!$.isNumeric(datos[i].total_inasistente))
					total_inasistente=0;
				else
					total_inasistente=datos[i].total_inasistente;
				if(!$.isNumeric(datos[i].total_suspendida))
					total_suspendida=0;
				else
					total_suspendida=datos[i].total_suspendida;
				if(!$.isNumeric(datos[i].total_atendido))
					total_atendido=0;
				else
					total_atendido=datos[i].total_atendido;
				cadena = '<tr>' +
								'<td>' + datos[i].nombre + '</td>' +
								'<td style="text-align:center;">' + total_inasistente + '</td>' +
								'<td style="text-align:center;">' + total_suspendida + '</td>' +
								'<td style="text-align:center;">' + total_atendido + '</td>' +
								'</tr>';
				$('#tabla_total_general_motivo_status tbody').append(cadena);
				if (!$('#tabla_total_general_motivo_status tbody').is(':visible')) {
					$('#tabla_total_general_motivo_status caption').click();
				}
			}
		},
		error: function() {
			alert('Se ha producido un error');
		}
	});
	return true;
}


function get_total_especialidades() {
	var post = "fecha_inicio_e=" + $('[name=fecha_inicio_e]').val();
	post += "&fecha_fin_e=" + $('[name=fecha_fin_e]').val();
	var url = base_url + 'estadisticas/get_total_especialidades';
	
	//(post+" " +url);
	$.ajax({
		url: url,
		data: post,
		processData: 'false',
		dataType: 'json',
		type: "POST",
		success: function(datos) {
			$('#tabla_total_especialidades tbody').html('');
			for (var i = 0; i < datos.length; i++) {
				if(!$.isNumeric(datos[i].total))
					total=0;
				else
					total=datos[i].total;
				if(!$.isNumeric(datos[i].total_evaluacion))
					total_evaluacion=0;
				else
					total_evaluacion=datos[i].total_evaluacion;
				if(!$.isNumeric(datos[i].total_tratamiento))
					total_tratamiento=0;
				else
					total_tratamiento=datos[i].total_tratamiento;
				if(!$.isNumeric(datos[i].total_reevaluacion))
					total_reevaluacion=0;
				else
					total_reevaluacion=datos[i].total_reevaluacion;
				cadena = '<tr>' +
								'<td>' + datos[i].nombre + '</td>' +
								'<td style="text-align:center;">' + total + '</td>' +
								'<td style="text-align:center;">' + total_evaluacion + '</td>' +
								'<td style="text-align:center;">' + total_tratamiento + '</td>' +
								'<td style="text-align:center;">' + total_reevaluacion + '</td>' +
								'</tr>';
				$('#tabla_total_especialidades tbody').append(cadena);
				if (!$('#tabla_total_especialidades tbody').is(':visible')) {
					$('#tabla_total_especialidades caption').click();
				}
			}
		},
		error: function() {
			alert('Se ha producido un error');
		}
	});
	return true;
}

function get_estadisticas_generales(){
	get_total_citas();
	get_total_pacientes();
	get_total_general_status();
	get_total_general_motivo();
	get_total_general_motivo_status();
}

function get_estadisticas_especialidad(){
	get_total_especialidades();
}
	
	$.mask.definitions['*']='[24]';
	$(".telefono").mask("(0*99)999-9999");
	$.mask.definitions['+']='[ve]';
	
	$(".cedula").mask("+-9999999?999");
	
	
	$.mask.definitions['m']='[01]';
	$.mask.definitions['d']='[0123]';
	$.mask.definitions['Y']='[12]';
	$.mask.definitions['y']='[089]';
     $(".fecha").mask("d9-m9-Yy99");
	
$("#btn_generar").click(function(){
	get_total_citas();
	get_total_pacientes();
})