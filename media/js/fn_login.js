var f = '#form_login ';
function verificar_usuario() {
  if (!verificar(f, ['cedula', 'clave']))
    return false;
  $(f+':submit').button('loading');
  var post = $(f).serialize();
  var enlace;
  enlace = base_url + 'usuarios/iniciar_session';
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f+':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1) {
        $(f).append(alerta('alert-info', '<strong>Usuario o contraseña incorrecto.</strong> Verifique los datos he intente de nuevo'));
        return false;
      } else {
        $(location).attr('href', base_url);
      }
    },
    error: function() {
      $(f+':submit').button('reset');
      $(f).append(alerta('alert-danger', '<strong>No se ha podido verificar los datos.</strong>'));
    }
  });
}

$(document).ready(function() {

  $(".positive-integer").numeric({decimal: false, negative: false}, function() {
    alert("Positive integers only");
    this.value = "";
    this.focus();
  });

  $(f).submit(function(event) {
    event.preventDefault();
    verificar_usuario();
  });
  $('[name=cedula]').focus();

});