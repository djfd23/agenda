<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard Template for Bootstrap</title>

    <!-- Bootstrap core CSS -->
    <!-- Bootstrap -->
    <link href="<?php echo base_url(); ?>media/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="<?php echo base_url(); ?>media/bootstrap/css/bootstrap-theme.min.css" rel="stylesheet" media="screen">
    <!--<link href="<?php echo base_url(); ?>media/bootstrap/css/bootstrap_united.min.css" rel="stylesheet" media="screen">-->
    <link href="<?php echo base_url(); ?>media/bootstrap/css/dashboard.css" rel="stylesheet" media="screen">
    <!-- Just for debugging purposes. Don't actually copy this line! -->
    <!--[if lt IE 9]><script src="../../assets/js/ie8-responsive-file-warning.js"></script><![endif]-->

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
      @font-face
      {
        font-family: 'Ubuntu';
        font-style: normal;
        font-weight: 400;
        src: local('Ubuntu'), url(<?php echo base_url(); ?>media/bootstrap/fonts/ubuntu.woff) format('woff');
      }
    </style>
  </head>

  <body>

    <div class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <div class="container-fluid">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="#">Citas Médicas</a>
        </div>
        <div class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Settings</a></li>
            <li><a href="#">Profile</a></li>
            <li><a href="#">Help</a></li>
          </ul>
          <form class="navbar-form navbar-right">
            <input type="text" class="form-control" placeholder="Search...">
          </form>
        </div>
      </div>
    </div>

    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-3 col-md-2 sidebar">
          <ul class="nav nav-sidebar">
            <li class="active"><a href="#">Pacientes</a></li>
            <li><a href="#">Citas</a></li>
            <li><a href="#">Especialistas</a></li>
            <li><a href="#">Reportes</a></li>
            <li><a href="#">Estadisticas</a></li>
          </ul>
        </div>
        <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
          <h1 class="page-header">Pacientes</h1>

          <form class="form-inline" role="form" style="margin-bottom:10px;" id="form_buscar">

            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editar_identificacion">
              <span class="glyphicon glyphicon-plus-sign"></span> Agregar Paciente</button>

            <div class="form-group">
              <label class="sr-only">Límite</label>
              <select class="form-control" id="limit">
                <?php
                foreach ($limites as $row) {
                  echo '<option value="' . $row->nombre . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group">
              <label class="sr-only">Buscar </label>
              <input type="text" class="form-control" id="buscar" placeholder="Buscar">
              <input type="file" class="form-control" id="archivo" placeholder="Seleccione un archivo">
            </div>
            <button type="submit" class="btn btn-default" id="btn_buscar" data-loading-text="Buscando..."><span class="glyphicon glyphicon-search"></span> Buscar</button>
          </form>

          <div class="table-responsive">
            <table class="table table-hover" id="tabla_pacientes">
              <thead>
                <tr class="active"><th class="col-xs-1">Historia</th><th class="col-xs-3">Nombre</th><th class="col-xs-2">F. Nacimiento</th>
                  <th class="col-xs-3">Teléfonos</th><th class="col-xs-2">Referido</th><th class="col-xs-1">Estatus</th></tr>
              </thead>
              <tbody>
                <?php foreach ($lista as $row) { ?>
                  <tr href="<?php echo base_url() . 'pacientes/ver/' . $row->id; ?>">
                    <td><?php echo $row->historia; ?></td>
                    <td><?php echo $row->nombre . ' ' . $row->apellido; ?></td>
                    <td><?php echo $row->fecha_nacimiento; ?></td>
                    <td><?php
                      echo $row->telefono1;
                      if (strlen($row->telefono2) > 4)
                        echo ', ' . $row->telefono2;
                      ?></td>
                    <td><?php echo $row->referido_nombre; ?></td>
                    <td><span class="label label-success"><?php echo $row->status_nombre; ?></span></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
            <?php echo $enlaces; ?>


          </div>
        </div>
      </div>

      <!-- Bootstrap core JavaScript
      ================================================== -->
      <!-- Placed at the end of the document so the pages load faster -->
      <script src="<?php echo base_url(); ?>media/jquery-1.11.min.js"></script>
      <script src="<?php echo base_url(); ?>media/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?php echo base_url(); ?>media/holder.min.js"></script>

      <?php echo $modal_identificacion; ?>

      <script src="<?php echo base_url(); ?>media/js/fn_pacientes.js"></script>
      <script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
      <script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
      <script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
      <script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
      <script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
      <script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
      <script src="<?php echo base_url(); ?>media/js/fn_pacientes_nuevos.js"></script>      

  </body>
</html>
