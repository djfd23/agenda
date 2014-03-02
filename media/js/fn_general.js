var offset = 0;

function actualizar(i)
{
  var f = '#formBuscar ';
  $(f + ':submit').button('loading');
  var url;
  if (i == 0 || i == base_url + 'general/filtrar/')
    url = base_url + 'general/filtrar/0';
  else
    url = i;
  offset = url;
  $.ajax({
    url: url,
    data: $(f).serialize(),
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(data)
    {
      $('#tabla_general tbody').html('');
      $('.table-responsive h4, .pagination').remove();
//			$('.pagination').remove();
      $.each(data.datos, function(i, item) {
        cadena = '<tr>' +
                '<td>' + item.id + '</td>' +
                '<td>' + item.nombre + '</td>' +
                '<td><button class="btn btn-xs" onclick="get(' + item.id + ')">' +
                '<span class="glyphicon glyphicon-edit"></span></i></button>' +
                ' <button class="btn btn-xs" onclick="eliminar(' + item.id + ')">' +
                '<span class="glyphicon glyphicon-minus-sign"></span></button></td>' +
                '</tr>';
        $('#tabla_general tbody').append(cadena);
        if (!$('#tabla_general tbody').is(':visible'))
          $('#tabla_general caption').click();
      });
      $('.table-responsive').append(data.paginacion);
      if (data.total == 0)
        $('.table-responsive').append('<h4>No se encontraron resultados para ' + $(f + ' [name=buscar]').val() + '</h4>');
      enlaces_paginacion();
      $(f + ':submit').button('reset');
    },
    error: function()
    {
      $('#tabla_general').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f + ':submit').button('reset');
    }
  });
  return true;
}

function get(id)
{
  var url = base_url + 'general/get';
  var f = '#formGeneral ';
  var post = "tabla=" + $(f + '[name=tabla]').val();
  post += "&id=" + id;
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(data)
    {
      $('#generalModal ').modal('show');
      $(f + '[name=id]').val(data.id);
      $(f + '[name=nombre]').val(data.nombre);
    },
    error: function()
    {
      $('#tabla_general').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function eliminar(id)
{
  var url = base_url + 'general/get';
  var f = '#formGeneral ';
  var post = "tabla=" + $(f + '[name=tabla]').val();
  ;
  post += "&id=" + id;
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(data)
    {
      var msj = '<strong>¿Seguro quiere eliminar a ' + data.nombre + '?</strong> Recuerde que una vez eliminado no hay posibilidad de recuperar.<br>';
      msj += '<a href="#" data-dismiss="alert" aria-hidden="true"><strong>Cancelar</strong></a> o ';
      msj += '<a href="#" onclick="eliminar_p2(' + data.id + ')">Aceptar</a>';
      $('#tabla_general').before(alerta2('alert-warning', msj, 'del_' + data.id));
    },
    error: function()
    {
      $('#tabla_general').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function eliminar_p2(id) {
  if (!confirm('Esta seguro. ¿Desea eliminarla?'))
    return false;
  var post = "tabla=" + $('#formGeneral [name=tabla]').val();
  post += "&id=" + id;
  var url = base_url + 'general/eliminar';
  $.ajax({
    url: url,
    data: post,
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(data)
    {
      if (data == 1)
      {
        actualizar(0);
        $('[name=del_' + id + ']').remove();
        $('#tabla_general').before(alerta('alert-info', '<strong>Eliminación realizada con exito.</strong>'));
      }
      else
      {
        $('[name=del_' + id + ']').remove();
        $('#tabla_general').before(alerta('alert-danger', '<strong>No se pudo eliminar el registro.</strong> Es posible que otros registro dependan de este y por seguridad no se elimina! Para mayor información comuniquese con los administradores del sistema.'));
      }
    },
    error: function()
    {
      $('[name=del_' + id + ']').remove();
      $('#tabla_general').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function guardar() {
  var f = '#formGeneral '; //id del formulario
  if (!verificar(f, ['nombre']))
    return false;
  $(f + ':submit').button('loading');
  var enlace;
  if ($(f + '[name=id]').val() == '')
    enlace = base_url + "general/agregar";
  else
    enlace = base_url + "general/editar";
  $.ajax({
    url: enlace,
    data: $(f).serialize(),
    processData: 'false',
    type: "POST",
    success: function(data) {
      $(f + ' :submit').button('reset');
      if (!$.isNumeric(data) || data < 1)
      {
        alert(data);
        if (data == "-2")
          $('.modal-body').append(alerta('alert-danger', '<strong>Ya existe otro registro con el mismo nombre.</strong>'));
        else
          $('.modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los data he intente de nuevo'));
        return false;
      }
      else
      {
        if ($(f + ' [name=id]').val() == '')
          $(f + ' [name=id]').val(data);
        $('.modal-body').append(alerta('alert-info', '<strong>Registro guardado con exito.</strong>'));
        actualizar(offset);
        $('#generalModal').modal('hide');
      }
    },
    error: function() {
      $('.modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f + ' :submit').button('reset');
    }
  });
}

$(document).ready(function() {
  $('#formGeneral').submit(function(e) {
    e.preventDefault();
    guardar();
  });

  $('#formBuscar').submit(function(e) {
    e.preventDefault();
    actualizar(0);
  });

  $('#form_bucar [name=limit]').change(function(e) {
    e.preventDefault();
    actualizar(0);
  });

  enlaces_paginacion();

  $('#generalModal').on('hidden.bs.modal', function() {
    limpiar_form('#formGeneral ', ['id', 'nombre']);
    $('#generalModal .alert').remove();
  });
  $('#generalModal').on('shown.bs.modal', function() {
    $('#formGeneral [name=nombre]').focus();
  });
});