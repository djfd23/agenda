var f_her = '#form_hermanos ';
var t_her = '#tabla_hermanos ';
var i_her = '#info_hermanos ';


function hermanos_guardar() {
  $(f_her + ':submit').button('loading');
  $.ajax({
    url: base_url + "pacientes/guardar_hermano",
    data: $(f_her).serialize(),
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f_her + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        $(f_her).append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }
      else
      {
        $(f_her).append(alerta('alert-info', '<strong>Hermano guardado con exito.</strong>'));
        actualizar_tabla_hermanos();
        $('#hermanosModal').modal('hide');
      }
    },
    error: function() {
      $(f_her).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_her + ':submit').button('reset');
    }
  });
}

function actualizar_tabla_hermanos()
{
  var post = 'id=' + $(f_her + '[name=paciente]').val();
  var url, cadena;
  url = base_url + 'pacientes/get_hermanos';
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      $(t_her + 'tbody').html('');
      for (var i = 0; i < datos.length; i++)
      {
        cadena = '<tr>';
        cadena += '<td>' + datos[i].edad + '</td>';
        cadena += '<td>' + datos[i].sexo_nombre + '</td>';
        cadena += '<td>' + datos[i].sano + '</td>';
        cadena += '<td>' + datos[i].patologia + '</td>';
        cadena += '<td> ';
        cadena += ' <button type="button" class="btn btn-xs btn-info" onclick="hermano_editar(' + datos[i].id + ');"><span class="glyphicon glyphicon-edit"></span></button>';
        cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="hermano_eliminar(' + datos[i].id + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
        cadena += '</tr>';
        $(t_her + 'tbody').append(cadena);
        if (!$(t_her + 'tbody').is(':visible'))
          $(t_her + 'caption').click();
      }
    },
    error: function()
    {
      $(i_her).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function hermano_eliminar(id) {
  if (!confirm('Esta seguro. ¿Desea eliminar al hermano?'))
    return false;
  var post = "id=" + id;
  $.ajax({
    url: base_url + 'pacientes/eliminar_hermano',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      if (datos == 1)
      {
        actualizar_tabla_hermanos();
        $(i_her).append(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      }
      else
      {
        $(i_her).append(alerta('alert-danger', '<strong>No se pudo eliminar al hermano.</strong>'));
      }
    },
    error: function()
    {
      $(i_her).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function hermano_editar(id)
{
  var post = 'id=' + id;
  $.ajax({
    url: base_url + 'pacientes/get_hermano',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      $(f_her + '[name=id]').val(datos.id);
      $(f_her + '[name=edad]').val(datos.edad);
      $(f_her + '[name=sexo]').val(datos.sexo);
      $(f_her + '[name=sano]').val(datos.sano);
      $(f_her + '[name=patologia]').val(datos.patologia);
      $('#hermanosModal').modal('show');
    },
    error: function()
    {
      $(i_her).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {
  $(f_her).submit(function(e) {
    e.preventDefault();
    hermanos_guardar();
  });
  $('#hermanosModal').on('hidden.bs.modal', function() {
    $('#hermanosModal .alert').remove();
    $(f_her).get(0).reset();
    $(f_her + '[name=id]').val('');
  });
});