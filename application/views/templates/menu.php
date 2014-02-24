<nav class="navbar navbar-default navbar-fixed-top" role="navigation">
  <!-- Brand and toggle get grouped for better mobile display -->
  <div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
      <span class="sr-only">Toggle navigation</span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
    </button>
    <a class="navbar-brand" href="<?php echo base_url();?>">Citas Médicas</a>
  </div>

<?php
if(strlen($menu)>1){ ?>
  <!-- Collect the nav links, forms, and other content for toggling -->
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
    <ul class="nav navbar-nav">
      <li <?php if($menu === 'pacientes') echo 'class="active"';?>><a href="<?php echo base_url().'pacientes';?>">Pacientes</a></li>
      <li <?php if($menu === 'especialistas') echo 'class="active"';?>><a href="<?php echo base_url().'citas/especialistas';?>">Especialistas</a></li>
      <li <?php if($menu === 'mis_citas') echo 'class="active"';?>><a href="<?php echo base_url().'citas';?>">Mis Citas</a></li>
    </ul>
    <ul class="nav navbar-nav navbar-right">
      <li class="dropdown <?php if($menu === 'administrar') echo ' active';?>">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Administrar <b class="caret"></b></a>
        <ul class="dropdown-menu">
          <li><a href="<?php echo base_url().'usuarios';?>">Usuarios</a></li>
          <li><a href="<?php echo base_url().'general/grupos_usuarios';?>">Grupos de Usuarios</a></li>
          <li><a href="<?php echo base_url().'general/status_citas';?>">Estatus de Usuarios</a></li>
          <li><a href="<?php echo base_url().'general/motivos_citas';?>">Motivos de Citas</a></li>
          <li><a href="<?php echo base_url().'general/status_citas';?>">Estatus de Citas</a></li>
          <li><a href="<?php echo base_url().'general/status_pacientes';?>">Estatus de Pacientes</a></li>
          <li><a href="<?php echo base_url().'general/referentes';?>">Referentes</a></li>
          <li><a href="<?php echo base_url().'general/diagnosticos';?>">Diagnosticos</a></li>
          <li><a href="<?php echo base_url().'general/especialidades';?>">Especialidades</a></li>
          <li><a href="<?php echo base_url().'general/turnos';?>">Turnos</a></li>
          <li><a href="<?php echo base_url().'general/estados';?>">Estados</a></li>
          <li><a href="<?php echo base_url().'municipios';?>">Municipios</a></li>
          <li><a href="<?php echo base_url().'parroquias';?>">Parroquias</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Usuario <b class="caret"></b></a>
        <ul class="dropdown-menu">
          <li><a href="#">Configurar mi cuenta</a></li>
          <li class="divider"></li>
          <li><a href="#">Salir</a></li>
        </ul>
      </li>
    </ul>
  </div>
	<?php } ?>
<!-- /.navbar-collapse -->
</nav>