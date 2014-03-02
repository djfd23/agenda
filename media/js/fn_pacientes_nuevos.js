function filtrarTeclas()
{
  var item =
          ['[name=l_nacimiento]', '[name=direccion]', '[name=observaciones]'];
  var item2 =
          ['[name=nombre]', '[name=apellido]'];
  for (var i = 0; i < item.length; i++) {
    $(item[i]).keypress(function() {
      return soloPermitidos(event);
    });
  }
  for (var i = 0; i < item2.length; i++) {
    $(item2[i]).keypress(function() {
      return soloLetras(event);
    });
  }
}

function verificar_paciente()
{
  var item = ['status', 'nombre', 'apellido', 'sexo', 'f_nacimiento', 'l_nacimiento',
    'telefono', 'direccion', 'estado', 'municipio', 'parroquia'];
  verificar('#form_identificacion ',item);
    if (!verificar(f, ['nombre']))
    return false;
}

function guardar() {
//  if (!verificar_paciente())
//    return false;
  var f = '#form_identificacion ';
  $(f+':submit').button('loading');
  var post = $(f).serialize();
  var enlace = base_url + "pacientes/guardar";
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
			alert(datos);
      $(f+':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        $(f+'.modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }
      else
      {
        $(f+'.modal-body').append(alerta('alert-info', '<strong>Paciente guardado con exito.</strong>'));
        alert($(f+'[name=id]').val());
        if ($(f+'[name=id]').val() == '')
          parent.location = base_url + 'pacientes/ver/' + datos;

      }
    },
    error: function() {
      $('#form_identificacion .modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $('#form_identicacion :submit').button('reset');
    }
  });
}

function actualizar_municipios()
{
  $('[name=municipio]').html('<option value="">Municipios</option>');
  $('[name=parroquia]').html('<option value="">Parroquias</option>');
  if ($('[name=estado]').val() === '')
    return false;
  var post = 'estado=' + $('[name=estado]').val();
  var url = base_url + 'municipios/get';
  var cadena;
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
      $('[name=municipio]').append(cadena);
    },
    error: function()
    {
      $('#form_identificacion .modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function actualizar_parroquias()
{
  $('[name=parroquia]').html('<option value="">Parroquias</option>');
  if ($('[name=municipio]').val() === '')
    return false;
  var post = 'estado=' + $('[name=estado]').val();
  post += '&municipio=' + $('[name=municipio]').val();
  var url = base_url + 'parroquias/get';
  var cadena;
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
      $('[name=parroquia]').append(cadena);
    },
    error: function()
    {
      $('#form_identificacion .modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}


$(document).ready(function() {
  filtrarTeclas();
  $(".numeric").numeric();
  $(".integer").numeric(false, function() {
    alert("Integers only");
    this.value = "";
    this.focus();
  });
  $(".positive").numeric({negative: false}, function() {
    alert("No negative values");
    this.value = "";
    this.focus();
  });
  $(".positive-integer").numeric({decimal: true, negative: false}, function() {
    alert("Positive integers only");
    this.value = "";
    this.focus();
  });

  $('#form_identificacion').submit(function(e) {
    e.preventDefault();
    guardar();
  });

  $('[name=estado]').change(function(e) {
    actualizar_municipios();
  });

  $('[name=municipio]').change(function(e) {
    actualizar_parroquias();
  });

  $('[name=f_nacimiento]').datetimepicker({
    pickTime: false,
    language: 'es'
  });

  $('[name=f_ingreso]').datetimepicker({
    pickTime: false,
    language: 'es'
  });

  $.mask.definitions[','] = '[24]';
  $.mask.definitions[';'] = '[1-9]';
  $('.phone').mask('0,9;-9999999');
  $('[name=f_nacimiento]').mask('99-99-9999');
  $('[name=f_ingreso]').mask('99-99-9999');
});