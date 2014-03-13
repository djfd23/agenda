
<div class="container" style="margin-top: 50px;">
  <div class="col-xs-4 col-xs-offset-4 well" style="padding-top: 20px;">
    <form role="form" id="form_login">
      <div class="row">
        <h3 style="padding:0; margin-top: 0; text-align: center;">Inicio de Sesión</h3><hr>
        <div class="form-group" align="center">
          <img class="img-responsive" src="<?php echo base_url() . 'media/iconos/offline_user.png'; ?>">
        </div>
        <div class="form-group col-xs-12">
          <label>Cedula</label>
          <input type="text" class="form-control" name="cedula" placeholder="Cedula">
        </div>
        <div class="form-group col-xs-12">
          <label >Contraseña</label>
          <input type="password" class="form-control" name="clave" placeholder="Contraseña">
        </div>
        <div class="col-xs-12" align="center">
          <button type="submit" class="btn btn-success" data-loading-text="Verificando...">Acceder</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_login.js"></script>
