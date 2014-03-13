var f_diag = '#form_diagnosticos ';
var t_diag = '#tabla_diagnosticos ';
var i_diag = '#info_diagnosticos ';

function diagnostico_nuevo() {
  $('[name=nombre]').val('');
  if ($(f_diag + '[name=diagnostico]').val() === "-100")
    $(f_diag + '[name=nombre]').removeAttr('disabled');
  else
    $(f_diag + '[name=nombre]').attr('disabled', 'disabled');

}

function diagnosticos_guardar() {
  $(f_diag + ':submit').button('loading');
  $.ajax({
    url: base_url + "pacientes/agregar_diagnostico",
    data: $(f_diag).serialize(),
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f_diag + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        if (!$.isNumeric(datos) || datos == -2)
          $(i_diag).append(alerta('alert-danger', '<strong>El diagnostico ya se encuentra en nuestra base de datos</strong>. Seleccionelo de la lista he intente agregar de nuevo'));
        else
          $(i_diag).append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }
      else
      {
        $(i_diag).append(alerta('alert-info', '<strong>Diagnostico asignado con exito.</strong>'));
        actualizar_tabla_diagnosticos();
        actualizar_diagnosticos();
        $(f_diag + '[name=nombre]').val('');
        $(f_diag + '[name=nombre]').attr('disabled', 'disabled');
      }
    },
    error: function() {
      $(i_diag).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_diag + ':submit').button('reset');
    }
  });
}

function actualizar_tabla_diagnosticos()
{
  var post = 'id=' + $(f_diag + '[name=paciente').val();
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
      $(t_diag + 'tbody').html('');
      for (var i = 0; i < datos.length; i++)
      {
        cadena = '<tr>';
        cadena += '<td>' + datos[i].diagnostico_nombre + '</td>';
        cadena += '<td> ';
        cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="diagnostico_eliminar(' + datos[i].diagnostico + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
        cadena += '</tr>';
        $(t_diag + 'tbody').append(cadena);
        if (!$(t_diag + 'tbody').is(':visible'))
          $(t_diag + 'caption').click();
      }
    },
    error: function()
    {
      $(t_diag).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function diagnostico_eliminar(diagnostico) {
  if (!confirm('Esta seguro. ¿Desea eliminarla?'))
    return false;
  var post = "paciente=" + $(f_diag + '[name=paciente]').val();
  post += "&diagnostico=" + diagnostico;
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
        $(i_diag).append(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      }
      else
      {
        $(i_diag).append(alerta('alert-danger', '<strong>No se pudo eliminar el diagnostico.</strong>'));
      }
    },
    error: function()
    {
      $(i_diag).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function actualizar_diagnosticos()
{
  var url = base_url + 'general/get1';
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
      for (var i = 0; i < datos.length; i++)
      {
        cadena += '<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>';
      }
      cadena += '<option value="-100">+ Nuevo Diagnostico</option>';
      $(f_diag + '[name=diagnostico]').html(cadena);
    },
    error: function()
    {
      $(i_diag).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {

  $(f_diag).submit(function(e) {
    e.preventDefault();
    diagnosticos_guardar();
  });

  $(f_diag + '[name=diagnostico]').change(function() {
    diagnostico_nuevo();
  });
});