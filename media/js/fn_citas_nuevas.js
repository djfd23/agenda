var f_cita = '#form_cita ';
var m_cita = '#citaModal ';
var t_cita_esp = '#tabla_citas_especialista ';
var t_cita_pac = '#tabla_citas_paciente ';

function citas_especialista_actualizar(especialista, fecha) {
  if (especialista === '' || fecha === '') {
    $(t_cita_esp + 'tbody').html('');
    return false;
  }
  var post = 'especialista=' + especialista;
  post += '&fecha=' + fecha;
  var cadena;
  $.ajax({
    url: base_url + 'citas/citas_especialistas',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      $(t_cita_esp + 'tbody').html('');
      for (var i = 0; i < datos.length; i++) {
        cadena = '<tr>';
        if (datos[i].historia !== null)
          cadena += '<td>' + datos[i].historia + '</td>';
        else
          cadena += '<td></td>';
        cadena += '<td>' + datos[i].paciente_nombre + '</td>' +
                '<td>' + datos[i].motivo_nombre + '</td>';
        cadena += '<td>' + datos[i].referido_nombre + '</td>';
        cadena += '</tr>';
        $(t_cita_esp + 'tbody').append(cadena);
        if (!$(t_cita_esp + 'tbody').is(':visible'))
          $(t_cita_esp + 'caption').click();
      }
    },
    error: function() {
      $('#tabla').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_especialista(especialista, fecha) {
  if (especialista === '' || fecha === '') {
    $(t_cita_esp + 'tbody').html('');
    return false;
  }
  var post = 'especialista=' + especialista;
  post += '&fecha=' + fecha;
  var cadena;
  $.ajax({
    url: base_url + 'citas/citas_especialistas',
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      $(t_cita_esp + 'tbody').html('');
      for (var i = 0; i < datos.length; i++) {
        cadena = '<tr>';
        if (datos[i].turno !== null)
          cadena += '<td>' + datos[i].turno + '</td>';
        else
          cadena += '<td></td>';
        if (datos[i].historia !== null)
          cadena += '<td>' + datos[i].historia + '</td>';
        else
          cadena += '<td></td>';
        cadena += '<td>' + datos[i].paciente_nombre + '</td>' +
                '<td>' + datos[i].motivo_nombre + '</td>';
        cadena += '<td>' + datos[i].referido_nombre + '</td>';
        cadena += '<td>' + datos[i].status_nombre + '</td>';
        cadena += '<td>';
        if (datos[i].turno === null && (grupo_usuario === 1 || grupo_usuario === 2 || grupo_usuario === 4))
          cadena += '<button type="button" class="btn btn-xs btn-success" onclick="citas_asignar_turno(' + datos[i].id + ');"><span class="glyphicon glyphicon-tag"></span></button>';
        cadena += ' <button type="button" class="btn btn-xs btn-info" onclick="citas_get(' + datos[i].id + ');"><span class="glyphicon glyphicon-edit"></span></button>';
        if (condicion !== -1 && datos[i].turno === null)
        cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="citas_eliminar(' + datos[i].id + ');"><span class="glyphicon glyphicon-minus-sign"></span></button>';
        cadena += '</td>';
        cadena += '</tr>';
        $(t_cita_esp + 'tbody').append(cadena);
        if (!$(t_cita_esp + 'tbody').is(':visible'))
          $(t_cita_esp + 'caption').click();
      }
    },
    error: function() {
      $('#tabla').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_paciente_actualizar(condicion) {
  var post = 'paciente=' + $(f_cita + '[name=paciente]').val();
  post += '&condicion=' + condicion;
  var url, cadena;
  url = base_url + 'citas/citas_pacientes';
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      $(t_cita_pac + 'tbody').html('');
      for (var i = 0; i < datos.length; i++)
      {
        cadena = '<tr>';        
        cadena += '<td>' + datos[i].fecha + '</td>';
        if (datos[i].turno === null)
          cadena += '<td></td>';
        else
          cadena += '<td>' + datos[i].turno + '</td>';
        if (datos[i].especialidad_nombre == 'Trabajo Social')
          cadena += '<td>Trabajo Social</td>';
        else
          cadena += '<td>' + datos[i].especialista_nombre + '(' + datos[i].especialidad_nombre + ')</td>';
        cadena += '<td>' + datos[i].motivo_nombre + '</td>';
        if (datos[i].status === 1 && datos[i].turno > 0)
          cadena += '<td>En Espera</td>';
        else
          cadena += '<td>' + datos[i].status_nombre + '</td>';
        cadena += '<td> ';
        if (condicion === 0 && datos[i].turno === null && (grupo_usuario === 1 || grupo_usuario === 2 || grupo_usuario === 4))
          cadena += '<button type="button" class="btn btn-xs btn-success" onclick="citas_asignar_turno(' + datos[i].id + ');"><span class="glyphicon glyphicon-tag"></span></button>';
        if (condicion !== -1)
          cadena += ' <button type="button" class="btn btn-xs btn-info" onclick="citas_get(' + datos[i].id + ');"><span class="glyphicon glyphicon-edit"></span></button>';
        if (condicion !== -1 && datos[i].turno === null)
        cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="citas_eliminar(' + datos[i].id + ');"><span class="glyphicon glyphicon-minus-sign"></span></button>';
        cadena += '</td>';
        cadena += '</tr>';
        $(t_cita_pac + 'tbody').append(cadena);
        if (!$(t_cita_pac + 'tbody').is(':visible'))
          $(t_cita_pac + 'caption').click();
      }
    },
    error: function() {
      $(t_cita_pac).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_get(id) {
  var url = base_url + 'citas/get';
  var post = "id=" + id;
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      $(m_cita).modal('show');
      $(f_cita + '[name=id]').val(datos.id);
      $(f_cita + '[name=fecha]').val(datos.fecha);
      $(f_cita + '[name=fecha]').attr('disabled','disabled');
      $(f_cita + '[name=especialista]').val(datos.especialista);
      if(grupo_usuario > 2){
        $(f_cita + '[name=especialista]').attr('disabled','disabled');        
      }
      $(f_cita + '[name=motivo]').val(datos.motivo);
      $(f_cita + '[name=status]').val(datos.status);
      $(f_cita + '[name=turno]').val(datos.turno);
      $(f_cita + '[name=observaciones]').val(datos.observaciones);
      $('#formulario').attr('class', 'form-group col-md-12');
      $('#tabla').attr('class', 'form-group hide');
      $(m_cita+'.modal-dialog').attr('style', '');
      $(f_cita + '.modal-footer').append('<button type="button" class="btn btn-danger pull-left" name="_suspender">Suspender</button>');
        $(f_cita+'[name=_suspender]').click(function(e) {
          e.preventDefault();
          $(f_cita+'[name=status]').val('4');
          cita_guardar();
        });

    },
    error: function() {
      $(t_cita_pac).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_asignar_turno(id) {
  if (!confirm('¿Seguro Desea Asignar el siguiente turno?'))
    return false;
  var url = base_url + 'citas/asignar_turno';
  var post = "id=" + id;
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      if (datos !== 1)
        $(t_cita_pac).before(alerta('alert-warning', '<strong>No se pudo asignar el turno, recuerde que solo puede asignar el turno el mismo día de la consulta.</strong>'));
      else
        citas_paciente_actualizar(0);
    },
    error: function() {
      $(t_cita_pac).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_eliminar(id) {
  var url = base_url + 'citas/get';
  var post = "id=" + id;
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      var msj = '<strong>¿Seguro quiere eliminar la cita de fecha ' + datos.fecha + ' con el especialista ' + datos.especialista_nombre + '?</strong> Recuerde que una vez eliminado no hay posibilidad de recuperar.<br>';
      msj += '<a href="#" data-dismiss="alert" aria-hidden="true"><strong>Cancelar</strong></a> o ';
      msj += '<a href="#" onclick="citas_eliminar_p2(' + datos.id + ')">Aceptar</a>';
      $(t_cita_pac).before(alerta2('alert-warning', msj, 'del_' + datos.id));
    },
    error: function() {
      $(t_cita_pac).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas_eliminar_p2(id) {
  if (!confirm('Esta seguro. ¿Desea eliminarla?'))
    return false;
  var post = "id=" + id;
  var url = base_url + 'citas/eliminar';
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      if (datos == 1) {
        citas_paciente_actualizar(0);
        $('[name=del_' + id + ']').remove();
        $(t_cita_pac).before(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      } else {
        $('[name=del_' + id + ']').remove();
        $(t_cita_pac).before(alerta('alert-danger', '<strong>No se pudo eliminar la cita.</strong> Solo los administradores pueden eliminar citas.'));
      }
    },
    error: function() {
      $('[name=del_' + id + ']').remove();
      $(t_cita_pac).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function cita_guardar() {
  $(f_cita + ':submit').button('loading');
  var post = $(f_cita).serialize();
  var enlace = base_url + "citas/guardar";
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
      console.log(datos);
      $(f_cita + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        if (datos == "-2")
          $(m_cita+'.modal-body').append(alerta('alert-danger', '<strong>Ya tiene otra cita con el mismo especialista en la fecha.</strong>'));
        else
          $(m_cita+'.modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }else{
        $('#modal_cita_nueva .modal-body').append(alerta('alert-info', '<strong>Registro guardado con exito.</strong>'));
        citas_paciente_actualizar(1);
        citas_especialista_actualizar($(f_cita+'[name=especialista]').val(),$(f_cita+'[name=fecha]').val());
        $('#l2').attr('class', '');
        $('#l0').attr('class', '');
        $('#l1').attr('class', 'active');
        $(m_cita).modal('hide');
      }
    },
    error: function() {
      $(m_cita+'.modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_cita + ':submit').button('reset');
    }
  });
}

$(document).ready(function() {
  $(f_cita).submit(function(e) {
    e.preventDefault();
    cita_guardar();
  });
  
  $(f_cita+'[name=_suspender]').click(function(e) {
    e.preventDefault();
    $(f_cita+'[name=status]').val('4');
    cita_guardar();
  });

  $('#l0 a').click(function(e) {
    e.preventDefault();
    citas_paciente_actualizar(0);
    $('#l1').attr('class', '');
    $('#l2').attr('class', '');
    $('#l0').attr('class', 'active');
  });

  $('#l1 a').click(function(e) {
    e.preventDefault();
    citas_paciente_actualizar(1);
    $('#l0').attr('class', '');
    $('#l2').attr('class', '');
    $('#l1').attr('class', 'active');
  });

  $('#l2 a').click(function(e) {
    e.preventDefault();
    citas_paciente_actualizar(-1);
    $('#l0').attr('class', '');
    $('#l1').attr('class', '');
    $('#l2').attr('class', 'active');
  });

  $(f_cita+'[name=especialista]').change(function() {
    citas_especialista_actualizar($(f_cita+'[name=especialista]').val(),$(f_cita+'[name=fecha]').val());
  });

  $(f_cita+'[name=fecha]').change(function() {
    citas_especialista_actualizar($(f_cita+'[name=especialista]').val(),$(f_cita+'[name=fecha]').val());
  });


  $(m_cita).on('hidden.bs.modal', function() {
    $(m_cita+'.alert').remove();
    $('#formulario').attr('class', 'form-group col-md-4');
    $('#tabla').attr('class', 'form-group col-md-8');
    $(m_cita+'.modal-dialog').attr('style', 'width: 90% !important;');
    $(f_cita).get(0).reset();
    $(f_cita+'[name=id]').val('');
    $(f_cita+'[name=status]').val('1');
    $(f_cita + '[name=fecha]').removeAttr('disabled');
    $(f_cita + '[name=_suspender]').remove();
    if(grupo_usuario != 3){
      $(f_cita + '[name=especialista]').removeAttr('disabled');      
    }
    $(t_cita_esp+'tbody').html('');
  });

  $(f_cita+'[name=fecha]').datetimepicker({
    pickTime: false,
    language: 'es'
  });

  $(f_cita+'[name=fecha]').mask('99-99-9999');

  $('#myTab a').click(function(e) {
    e.preventDefault();
    $(this).tab('show');
  });
});