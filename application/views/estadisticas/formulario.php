<div class="container">
  <div class="page-header">
    <h3 style="margin-top: 0px;">Estadísticas de Mundo de Sonrisas Caroní.</h3>
    <form class="form-inline" role="form" id="form_estadisticas">
      <div class="form-group">
        <label>Desde </label><br>
        <input type="text" class="form-control" placeholder="Desde" id="desde" data-format="DD-MM-YYYY" value="<?= date('d-m-Y') ?>">
      </div>
      <div class="form-group">
        <label>Hasta </label><br>
        <input type="text" class="form-control" placeholder="Hasta" id="hasta" data-format="DD-MM-YYYY" value="<?= date('d-m-Y') ?>">
      </div>
      <div class="form-group">
        <label style="color: #fff;">. </label><br>
        <button type="submit" class="btn btn-default">Ver Estadísticas</button>
      </div>
    </form>
  </div>
  <div class="container-fluid" id="resultado_gestion">
    <?php echo $view_estadisticas; ?>
  </div>
</div>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>

<script src="<?= base_url() . 'media/highcharts' ?>/js/highcharts.js"></script>
<script src="<?= base_url() . 'media/highcharts' ?>/js/modules/exporting.js"></script>
<script type="text/javascript">
  $('#form_estadisticas').submit(function(e) {
    e.preventDefault();
    $('#resultado_gestion').load('estadisticas/get/' + $('#desde').val() + '/' + $('#hasta').val());
  });

  $('#desde').mask('99-99-9999');
  $('#desde').datetimepicker({
    pickTime: false,
    language: 'es'
  });
  $('#hasta').mask('99-99-9999');
  $('#hasta').datetimepicker({
    pickTime: false,
    language: 'es'
  });

</script>