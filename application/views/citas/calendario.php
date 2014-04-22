<link rel="stylesheet" href="<?php echo base_url(); ?>media/bootstrap-calendar/css/calendar.css">
<link href="<?php echo base_url(); ?>media/font-awesome/css/font-awesome.css" rel="stylesheet">
<input type="hidden" name="_especialista" value="<?php echo $usuario->id;?>">
<div class="container">
  <!-- Three columns of text below the carousel -->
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
<div class="container">
  <!-- FOOTER -->
  <hr class="featurette-divider">
  <footer>
    <p class="pull-right">Abraham José &middot; Mendoza Carlos &middot; Salazar Edder</p>
    <p>&copy; 2014 Uneg &middot; Ingeniería en Sistemas &middot;</p>
  </footer>

</div><!-- /.container -->

<script type="text/javascript" src="<?php echo base_url(); ?>media/underscore-min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/language/es-ES.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/calendar.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>media/bootstrap-calendar/js/app.js"></script>
