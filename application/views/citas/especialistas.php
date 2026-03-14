<div class="container-fluid">
  <div class="row">

    <div class="col-sm-3 col-md-2 sidebar" id="especialista">
      <input type="text" class="form-control" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" name="_fecha" value="<?php echo date('d-m-Y'); ?>">
      <input type="hidden" name="_hoy" value="<?php echo date('d-m-Y'); ?>">
      <input type="hidden" name="_especialista" value="">
      <ul class="nav nav-sidebar">
        <?php
        foreach ($especialistas_dia as $row) {
          echo '<li><a href="' . $row->id . '" title="'.$row->especialidad_nombre.'">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        echo '<hr>';
        foreach ($especialistas_tarde as $row) {
          echo '<li><a href="' . $row->id . '" title="'.$row->especialidad_nombre.'">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        //Trabajo Social
        echo '<li><a href="16"><b>Trabajo Social</b></a></li>';
        ?>
      </ul>
    </div>

    <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
      <div class="page-header" style="margin-top: 0px;"><h3 id="titulo_citas">Seleccione un Especialista</h3></div>
      <div class="table-responsive" id="tabla">
        <table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
          <thead>
            <tr class="active">
              <th>Turno</th><th>Hist</th><th>Paciente</th><th>Motivo</th>
              <th>Observaciones</th><th>Estatus</th><th>Opciones</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<?php echo $modal_cita; ?>

<link href="<?php echo base_url(); ?>media/bootstrap/css/dashboard.css" rel="stylesheet" media="screen">

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>

<script src="<?php echo base_url(); ?>media/js/fn_citas.js"></script>

<script type="text/javascript">
var user_group = <?php echo $usuario->grupo_usuario; ?>;
  $(document).ready(function() {
    $('#especialista a').click(function(e) {
      e.preventDefault();
      $('#especialista li').removeClass('active');
      $(this).parent('li').addClass('active');
      var msj = ' del día ' + $('[name=_fecha]').val();
      if ($('[name=_fecha]').val() === $('[name=_hoy]').val())
        msj = ' del día de hoy';
      $('#titulo_citas').html('Citas de ' + $(this).text() + msj);
      $('[name=_especialista]').val($(this).attr('href'));
      citas_especialista();
    });
  });
</script>
