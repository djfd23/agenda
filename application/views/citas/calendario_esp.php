<link rel="stylesheet" href="<?php echo base_url(); ?>media/bootstrap-calendar/css/calendar.css">
<link href="<?php echo base_url(); ?>media/font-awesome/css/font-awesome.css" rel="stylesheet">

<div class="container-fluid">
  <div class="row">

    <div class="col-sm-3 col-md-2 sidebar" id="especialista">
      <input type="hidden" name="_especialista" value="1">
      <ul class="nav nav-sidebar">
        <?php
        foreach ($especialistas_dia as $row) {
          echo '<li><a href="'. base_url().'citas/cal_esp/'. $row->id . '">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        echo '<hr>';
        foreach ($especialistas_tarde as $row) {
          echo '<li><a href="'. base_url().'citas/cal_esp/'. $row->id . '">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        foreach ($especialistas_completo as $row) {
          echo '<li><a href="'. base_url().'citas/cal_esp/'. $row->id . '">' . $row->nombre . ' ' . $row->apellido . '</a></li>';
        }
        ?>
      </ul>
    </div>

    <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
      <div class="page-header">

        <div class="pull-right form-inline">
          <div class="btn-group">
            <button class="btn btn-primary" data-calendar-nav="prev"><< Ant</button>
            <button class="btn btn-default" data-calendar-nav="today">Hoy</button>
            <button class="btn btn-primary" data-calendar-nav="next">Sig >></button>
          </div>
          <div class="btn-group">
            <button class="btn btn-warning" data-calendar-view="year">Año</button>
            <button class="btn btn-warning active" data-calendar-view="month">Mes</button>
            <button class="btn btn-warning" data-calendar-view="week">Semana</button>
            <button class="btn btn-warning" data-calendar-view="day">Día</button>
          </div>
        </div>

        <h3><span class="text-muted">Calendario.</span></h3>
        <small></small>
        <div class="col-md-12" id="calendario" style=" margin-bottom: 20px; margin-top: 40px;"></div>
      </div>

    </div>
  </div>

</div>

<link href="<?php echo base_url(); ?>media/bootstrap/css/dashboard.css" rel="stylesheet" media="screen">

<script type="text/javascript" src="<?php echo base_url(); ?>media/underscore-min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/language/es-ES.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/calendar.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/app.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#especialista a').click(function(e) {
      e.preventDefault();
      $('#especialista li').removeClass('active');
      $(this).parent('li').addClass('active');
      $('[name=_especialista]').val($(this).attr('href'));
      calendar.setOptions({events_source: $(this).attr('href')});
      calendar.view();
    });
  });
</script>
