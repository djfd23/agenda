var f_cita = '#form_cita ';
var m_cita = '#citaModal ';
var t_cita_esp = '#tabla_citas_especialista ';

function process(date){
   var parts = date.split("-");
   return new Date(parts[2], parts[1] - 1, parts[0]);
}

function citas_especialista() {
  especialista = $('[name=_especialista]').val();
  fecha = $('[name=_fecha]').val();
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
        if (datos[i].referido == 0)
          cadena += '<td><a href="'+base_url+'pacientes/ver/'+datos[i].paciente+'">' + datos[i].paciente_nombre + '</a></td>';
        else
          cadena += '<td><a href="'+base_url+'pacientes/ver/'+datos[i].paciente+'">' + datos[i].paciente_nombre +' ('+ datos[i].referido_nombre+')'+ '</a></td>';
        cadena += '<td>' + datos[i].motivo_nombre + '</td>';
        cadena += '<td>' + datos[i].observaciones + '</td>';
        if (datos[i].turno !== null && datos[i].status == 1)
          cadena += '<td>En Espera</td>';
        else
          cadena += '<td>' + datos[i].status_nombre + '</td>';
        cadena += '<td>';
        if (datos[i].turno === null && $('[name=_fecha]').val() == $('[name=_hoy]').val())
          cadena += '<button type="button" class="btn btn-xs btn-success" onclick="citas2_asignar_turno(' + datos[i].id + ');"><span class="glyphicon glyphicon-tag"></span></button>';
        if (process($('[name=_fecha]').val()) >= process($('[name=_hoy]').val()) || (user_group <= 2))
          cadena += ' <button type="button" class="btn btn-xs btn-info" onclick="citas2_get(' + datos[i].id + ');"><span class="glyphicon glyphicon-edit"></span></button>';
        if ((datos[i].turno === null && process($('[name=_fecha]').val()) >= process($('[name=_hoy]').val())) || (user_group <= 2) ){
          cadena += ' <button type="button" class="btn btn-xs btn-danger" onclick="citas2_eliminar(' + datos[i].id + ');"><span class="glyphicon glyphicon-minus-sign"></span></button>';
        }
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

function citas2_asignar_turno(id) {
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
        $(t_cita_esp).before(alerta('alert-warning', '<strong>No se pudo asignar el turno, recuerde que solo puede asignar el turno el mismo día de la consulta.</strong>'));
      else
        citas_especialista(especialista,fecha);
    },
    error: function() {
      $(t_cita_esp).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas2_eliminar(id) {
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
      msj += '<a href="#" onclick="citas2_eliminar_p2(' + datos.id + ')">Aceptar</a>';
      $(t_cita_esp).before(alerta2('alert-warning', msj, 'del_' + datos.id));
    },
    error: function() {
      $(t_cita_esp).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function citas2_eliminar_p2(id) {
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
        citas_especialista(especialista,fecha);
        $('[name=del_' + id + ']').remove();
        $(t_cita_esp).before(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      } else {
        $('[name=del_' + id + ']').remove();
        $(t_cita_esp).before(alerta('alert-danger', '<strong>No se pudo eliminar la cita.</strong> Solo los administradores pueden eliminar citas.'));
      }
    },
    error: function() {
      $('[name=del_' + id + ']').remove();
      $(t_cita_esp).before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function cita2_guardar() {
  $(f_cita + ':submit').button('loading');
  var post = $(f_cita).serialize();
  var enlace = base_url + "citas/guardar";
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f_cita + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        if (datos == "-2")
          $(m_cita + '.modal-body').append(alerta('alert-danger', '<strong>Ya tiene otra cita con el mismo especialista en la fecha.</strong>'));
        else
          $(m_cita + '.modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      } else {
        $(m_cita+'.modal-body').append(alerta('alert-info', '<strong>Registro guardado con exito.</strong>'));
        citas_especialista(especialista,fecha);
        $(m_cita).modal('hide');
      }
    },
    error: function() {
      $(m_cita + '.modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_cita + ':submit').button('reset');
    }
  });
}

function citas2_get(id) {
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
      $(f_cita + '[name=paciente]').val(datos.paciente);
      $(f_cita + '[name=fecha]').val(datos.fecha);
      $(f_cita + '[name=fecha]').attr('disabled','disabled');
      $(f_cita + '[name=especialista]').val(datos.especialista);
      if($('[name=grupo_usuario]')>2){
        $(f_cita + '[name=especialista]').attr('disabled','disabled');        
      }
      $(f_cita + '[name=motivo]').val(datos.motivo);
      $(f_cita + '[name=status]').val(datos.status);
      $(f_cita + '[name=turno]').val(datos.turno);
      $(f_cita + '[name=observaciones]').val(datos.observaciones);
      
    },
    error: function() {
      $('#tabla').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {
  $(f_cita).submit(function(e) {
    e.preventDefault();
    cita2_guardar();
  });

  $(f_cita+'[name=_suspender]').click(function(e) {
    e.preventDefault();
    $(f_cita+'[name=status]').val('4');
    cita2_guardar();
  });
  
  $(m_cita).on('hidden.bs.modal', function() {
    $(m_cita+'.alert').remove();
    $(f_cita).get(0).reset();
    $(f_cita+'[name=id]').val('');
    $(f_cita+'[name=status]').val('');
    $(f_cita+'[name=paciente]').val('');
    $(f_cita+'[name=turno]').val('');
    $(f_cita + '[name=fecha]').removeAttr('disabled');
    $(f_cita + '[name=especialista]').removeAttr('disabled');
  });

  $(f_cita+'[name=fecha]').mask('99-99-9999');
  $(f_cita+'[name=fecha]').datetimepicker({
    pickTime: false,
    language: 'es'
  });

  $('[name=_fecha]').mask('99-99-9999');
  $('[name=_fecha]').datetimepicker({
    pickTime: false,
    language: 'es'
  });


  $('#myTab a').click(function(e) {
    e.preventDefault();
    $(this).tab('show');
  });

});