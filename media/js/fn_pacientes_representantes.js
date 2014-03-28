var f_rep = '#form_representante ';
var t_rep = '#tabla_representantes ';
var i_rep = '#info_representantes ';


function representantes_guardar() {
  $(f_rep + ':submit').button('loading');
  $.ajax({
    url: base_url + "pacientes/agregar_representante",
    data: $(f_rep).serialize(),
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f_rep + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        $(f_rep).append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }
      else
      {
        $(f_rep).append(alerta('alert-info', '<strong>Representante guardado con exito.</strong>'));
        actualizar_tabla_representantes();
        $('#representanteModal').modal('hide');
      }
    },
    error: function() {
      $(f_rep).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_rep + ':submit').button('reset');
    }
  });
}

function actualizar_tabla_representantes()
{
  var post = 'id=' + $(f_rep + '[name=paciente]').val();
  var url, cadena;
  url = base_url + 'pacientes/get_representantes_paciente';
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      $(t_rep + 'tbody').html('');
      for (var i = 0; i < datos.length; i++)
      {
        cadena = '<tr>';
        cadena += '<td>' + datos[i].cedula + '</td>';
        cadena += '<td>' + datos[i].representante_nombre + '</td>';
        cadena += '<td>' + datos[i].parentesco_nombre + '</td>';
        cadena += '<td>' + datos[i].ocupacion + '</td>';
        cadena += '<td> ';
        cadena += ' <button type="button" class="btn btn-xs btn-info" onclick="representante_editar(' + datos[i].representante + ');"><span class="glyphicon glyphicon-edit"></span></button>';
        cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="representante_eliminar(' + datos[i].representante + ');"><span class="glyphicon glyphicon-minus-sign"></span></button></td>';
        cadena += '</tr>';
        $(t_rep + 'tbody').append(cadena);
        if (!$(t_rep + 'tbody').is(':visible'))
          $(t_rep + 'caption').click();
      }
    },
    error: function()
    {
      $(i_rep).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function representante_eliminar(id) {
  if (!confirm('Esta seguro. ¿Desea eliminar al representante?'))
    return false;
  var post = "paciente=" + $(f_rep + '[name=paciente]').val();
  post += "&representante=" + id;
  $.ajax({
    url: base_url + 'pacientes/eliminar_representante',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      if (datos == 1)
      {
        actualizar_tabla_representantes();
        $(i_rep).append(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      }
      else
      {
        $(i_rep).append(alerta('alert-danger', '<strong>No se pudo eliminar al representante.</strong>'));
      }
    },
    error: function()
    {
      $(i_rep).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function autocompletar_representante()
{
  var post = 'cedula=' + $(f_rep + '[name=cedula]').val();
  $.ajax({
    url: base_url + 'pacientes/get_datos_representante',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      $(f_rep + '[name=representante1]').val(datos.id);
      $(f_rep + '[name=nombre]').val(datos.nombre);
      $(f_rep + '[name=apellido]').val(datos.apellido);
      $(f_rep + '[name=sexo]').val(datos.sexo);
      $(f_rep + '[name=f_nacimiento]').val(datos.f_nacimiento);
      $(f_rep + '[name=l_nacimiento]').val(datos.l_nacimiento);
      $(f_rep + '[name=direccion]').val(datos.direccion);
      $(f_rep + '[name=grado_instruccion]').val(datos.grado_instruccion);
      $(f_rep + '[name=ocupacion]').val(datos.ocupacion);
    },
    error: function()
    {
      $(i_rep).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function representante_editar(representante)
{
  var post = 'representante=' + representante;
  post += '&paciente=' + $(f_rep + '[name=paciente]').val();
  $.ajax({
    url: base_url + 'pacientes/get_representante',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos)
    {
      $(f_rep + '[name=representante]').val(datos.id);
      $(f_rep + '[name=cedula]').val(datos.cedula);
      $(f_rep + '[name=nombre]').val(datos.nombre);
      $(f_rep + '[name=apellido]').val(datos.apellido);
      $(f_rep + '[name=sexo]').val(datos.sexo);
      $(f_rep + '[name=f_nacimiento]').val(datos.f_nacimiento);
      $(f_rep + '[name=l_nacimiento]').val(datos.l_nacimiento);
      $(f_rep + '[name=direccion]').val(datos.direccion);
      $(f_rep + '[name=grado_instruccion]').val(datos.grado_instruccion);
      $(f_rep + '[name=ocupacion]').val(datos.ocupacion);
      $(f_rep + '[name=parentesco]').val(datos.parentesco);
      $('#representanteModal').modal('show');
    },
    error: function()
    {
      $(i_rep).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {
  $(f_rep).submit(function(e) {
    e.preventDefault();
    representantes_guardar();
  });
  $.mask.definitions['~'] = '[VEPvep]';
  $('[name=cedula]').mask('~-999999?9999');
  $(f_rep + '[name=cedula]').change(function() {
    autocompletar_representante();
  });
  $('#representanteModal').on('hidden.bs.modal', function() {
    $('#representanteModal .alert').remove();
    $(f_rep).get(0).reset();
    $(f_rep + '[name=representante]').val('');
    $(f_rep + '[name=representante1]').val('');
  });
});