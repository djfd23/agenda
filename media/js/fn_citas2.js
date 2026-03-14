var f_cita = '#form_cita ';
var m_cita = '#citaModal ';
var t_citas = '#tabla_mis_citas ';

function actualizarCitas() {
  var post = 'especialista=' + $('[name=especialista]').val();
  post += '&fecha=' + $('[name=fecha]').val();
  var cadena;
  $.ajax({
    url: base_url + 'citas/citas_especialistas',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      $(t_citas + 'tbody').html('');
      for (var i = 0; i < datos.length; i++) {
        cadena = '<tr>';
        if(datos[i].status == 4)
          cadena = '<tr class="danger">';
        if(datos[i].status == 3)
          cadena = '<tr class="success">';
        if(datos[i].status == 2)
          cadena = '<tr class="info">';

        if (datos[i].turno !== null)
          cadena += '<td>' + datos[i].turno + '</td>';
        else
          cadena += '<td></td>';
        if (datos[i].historia !== null)
          cadena += '<td>' + datos[i].historia + '</td>';
        else
          cadena += '<td></td>';
        
        if (datos[i].referido == 0)
          cadena += '<td>' + datos[i].paciente_nombre + '</td>';
        else
          cadena += '<td>' + datos[i].paciente_nombre +' ('+ datos[i].referido_nombre+ ')</td>';
        if (datos[i].diagnostico !== null)
          cadena += '<td>' + datos[i].diagnostico + '</td>';
        else
          cadena += '<td></td>';
        cadena += '<td>' + datos[i].motivo_nombre + '</td>';
        cadena += '<td>' + datos[i].observaciones + '</td>';
        cadena += '<td>';
        if (datos[i].turno !== null)
          cadena += '<a class="btn btn-xs btn-success" href="'+base_url+'citas/atender/' + datos[i].id + '" title="Atender Paciente"><span class="glyphicon glyphicon-ok"></span></a> ';
        cadena += '<a class="btn btn-xs btn-info" href="'+base_url+'pacientes/ver/' + datos[i].paciente + '" title="Ver datos del Paciente"><span class="glyphicon glyphicon-info-sign"></span></a> ';
        cadena += '</td>';
        cadena += '</tr>';
        $(t_citas + 'tbody').append(cadena);
        if (!$(t_citas + 'tbody').is(':visible'))
          $(t_citas + 'caption').click();
      }
    },
    error: function() {
      $('#tabla').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {
  setInterval(actualizarCitas, 15000);
});