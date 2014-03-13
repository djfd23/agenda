var f_iden = '#form_identificacion ';

function guardar() {
  $(f_iden + ':submit').button('loading');
  $.ajax({
    url: base_url + "pacientes/guardar",
    data: $(f_iden).serialize(),
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f_iden + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1) {
        $(f_iden + '.modal-body').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      } else {
        $(f_iden + '.modal-body').append(alerta('alert-info', '<strong>Paciente guardado con exito.</strong>'));
        if ($(f_iden + '[name=id]').val() == '')
          parent.location = base_url + 'pacientes/ver/' + datos;
        else
          parent.location = base_url + 'pacientes/ver/' + $(f_iden + '[name=id]').val();
          
      }
    },
    error: function() {
      $(f_iden + '.modal-body').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_iden + ':submit').button('reset');
    }
  });
}

function actualizar_municipios() {
  $('[name=municipio]').html('<option value="">Municipios</option>');
  $('[name=parroquia]').html('<option value="">Parroquias</option>');
  if ($('[name=estado]').val() === '')
    return false;
  $.ajax({
    url: base_url + 'municipios/get',
    data: 'estado=' + $('[name=estado]').val(),
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      for (var i = 0; i < datos.length; i++)
        $('[name=municipio]').append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
    },
    error: function() {
      $(f_iden + '.modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

function actualizar_parroquias() {
  $('[name=parroquia]').html('<option value="">Parroquias</option>');
  if ($('[name=municipio]').val() === '')
    return false;
  $.ajax({
    url: base_url + 'parroquias/get',
    data: 'estado=' + $('[name=estado]').val() + '&municipio=' + $('[name=municipio]').val(),
    processData: 'false',
    dataType: 'json',
    type: "POST",
    success: function(datos) {
      for (var i = 0; i < datos.length; i++)
        $('[name=parroquia]').append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
    },
    error: function() {
      $(f_iden + '.modal-body').before(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
  return true;
}

$(document).ready(function() {
  $(".positive-integer").numeric({decimal: true, negative: false}, function() {
    alert("Positive integers only");
    this.value = "";
    this.focus();
  });

  $(f_iden).submit(function(e) {
    e.preventDefault();
    guardar();
  });
  
  $('[name=estado]').change(function(e) {
    actualizar_municipios();
  });

  $('[name=municipio]').change(function(e) {
    actualizar_parroquias();
  });

	$('[type=fecha]').datetimepicker({
		pickTime: false,
    endDate:moment(),
		language: 'es'
	});

	$('[type=fecha]').mask('99-99-9999');

});