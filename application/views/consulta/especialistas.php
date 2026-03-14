<div class="container-fluid">
  <div class="row">

    <div class="col-sm-3 col-md-2 sidebar" id="especialista">
      <ul class="nav nav-sidebar">
        <?php
        foreach ($especialistas_dia as $row) {
          echo '<li><a href="'.$row->id.'" title="'.$row->especialidad_nombre.'">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        echo '<hr>';
        foreach ($especialistas_tarde as $row) {
          echo '<li><a href="'.$row->id.'" title="'.$row->especialidad_nombre.'">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        foreach ($especialistas_completo as $row) {
          echo '<li><a href="'.$row->id.'" title="'.$row->especialidad_nombre.'">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        ?>
      </ul>
    </div>

    <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
      <div class="page-header" style="margin-top: 0px;"><h3 id="titulo_citas">Seleccione un Especialista</h3></div>
      <div class="table-responsive" id="tabla">
        <table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
          <thead>
            <tr class="active">
              <th class="col-xs-1">Turno</th><th class="col-xs-1">Hist</th><th class="col-xs-3">Paciente</th><th class="col-xs-2">Motivo</th>
              <th class="col-xs-2">Referido</th><th class="col-xs-1">Estatus</th><th class="col-xs-1">Opciones</th>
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
$(document).ready(function(){
  $('#especialista a').click(function(e){
    e.preventDefault();
    $('#especialista li').removeClass('active');
    $(this).parent('li').addClass('active');
    $('#titulo_citas').html('Citas de '+$(this).text());
    citas_especialista($(this).attr('href'), <?php echo date('d-m-Y');?>);
    var especialista = $(this).attr('href');
    var fecha = <?php echo date('d-m-Y');?>;
  });
});
</script>
