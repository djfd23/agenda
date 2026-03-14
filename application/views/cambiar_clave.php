
<div class="container" style="margin-top: 50px;">
  <div class="col-xs-4 col-xs-offset-4 well" style="padding-top: 20px;">
    <form role="form" id="form_cambiar_clave">
      <div class="row">
        <h3 style="padding:0; margin-top: 0; text-align: center;">Cambiar Contraseña</h3><hr>
        <div class="form-group col-xs-12">
          <label>Nueva Contraseña</label>
          <input type="hidden" name="id" value="<?php echo $usuario->id; ?>">
          <input type="password" class="form-control" name="clave" placeholder="Nueva Contraseña">
        </div>
        <div class="form-group col-xs-12">
          <label >Repita Contraseña</label>
          <input type="password" class="form-control" name="clave2" placeholder="Repita Contraseña">
        </div>
        <div class="col-xs-12" align="center">
          <button type="submit" class="btn btn-success" data-loading-text="Cambiando...">Cambiar Contraseña</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script>
  var f = '#form_cambiar_clave ';
function cambiar_clave() {
  $(f+':submit').button('loading');
  var post = $(f).serialize();
  var enlace;
  enlace = base_url + 'usuarios/cambiar_clave';
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
      $(f+':submit').button('reset');
      if (!$.isNumeric(datos) || datos < 1) {
        $(f).append(alerta('alert-info', '<strong>Problemas al cambiar la contraseña.</strong> Verifique que las contraseñas coinciden.'));
        return false;
      } else {
        $(f).append(alerta('alert-success', '<strong>Contraseña cambiada con exito.</strong>'));
      }
    },
    error: function() {
      $(f+':submit').button('reset');
      $(f).append(alerta('alert-danger', '<strong>No se ha podido cambiar la clave.</strong>'));
    }
  });
}

$(document).ready(function() {
  $(f).submit(function(event) {
    event.preventDefault();
    cambiar_clave();
  });
  $('[name=clave]').focus();

});
</script>
