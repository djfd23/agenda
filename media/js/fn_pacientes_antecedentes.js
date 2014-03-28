var f_ant = '#form_antecedentes ';

function antecedentes_guardar() {
  $(f_ant + ':submit').button('loading');
  $.ajax({
    url: base_url + "pacientes/guardar_antecedentes",
    data: $(f_ant).serialize(),
    processData: 'false',
    type: "POST",
    success: function(datos) {
//      alert(datos);
      $(f_ant + ':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1)
      {
        $(f_ant).append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      }
      else
      {
        $(f_ant).append(alerta('alert-info', '<strong>Antecedentes guardado con exito.</strong>'));
      }
    },
    error: function() {
      $(f_ant).append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
      $(f_ant + ':submit').button('reset');
    }
  });
}

$(document).ready(function() {
  $(f_ant).submit(function(e) {
    e.preventDefault();
    antecedentes_guardar();
  });
});