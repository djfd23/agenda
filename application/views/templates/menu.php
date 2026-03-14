<nav class="navbar navbar-default navbar-fixed-top" role="navigation">
  <div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="<?php echo base_url(); ?>">Citas Médicas</a>
    </div>

    <?php
    $menu = strlen($menu) > 1 ? $menu : '';
    if ($this->session->userdata('logged') == TRUE) {
      ?>
      <!-- Collect the nav links, forms, and other content for toggling -->
      <div class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
          <li class="dropdown <?php if ($menu === 'pacientes') echo "active"; ?>">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#">Pacientes <b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="<?php echo base_url().'pacientes/'?>">Todos</a></li>
              <li><a href="<?php echo base_url().'pacientes/-2'?>">Con Historia</a></li>
              <li><a href="<?php echo base_url().'pacientes/3'?>">Operación Corazón</a></li>
              <li><a href="<?php echo base_url().'pacientes/1'?>">Cortesías Dirección</a></li>
            </ul>
          </li>
          <?php if ($usuario->grupo_usuario != 3) { ?>
            <li <?php if ($menu === 'especialistas') echo 'class="active"'; ?>><a href="<?php echo base_url() . 'citas/especialistas'; ?>"> Citas por Especialistas</a></li>
            <li <?php if ($menu === 'calendario') echo 'class="active"'; ?>><a href="<?php echo base_url() . 'citas/calendario2'; ?>"> Calendario</a></li>
            <?php
          }
          if (is_numeric($this->session->userdata('especialidad'))) {
            echo '<li';
            echo $menu === 'mis_citas' ? ' class="active"' : '';
            echo '><a href="' . base_url() . 'citas">Citas del día</a></li>';
            if ($usuario->grupo_usuario > 2) {
              echo '<li';
              echo $menu === 'calendario' ? ' class="active"' : '';
              echo '><a href="' . base_url() . 'citas/calendario">Calendario</a></li>';
            }
          }
          ?>
        </ul>
        <ul class="nav navbar-nav navbar-right">
          <li <?php if ($menu === 'estadisticas') echo 'class="active"'; ?>>
            <a href="<?php echo base_url() . 'estadisticas'; ?>">Estadisticas</a></li>
          <?php if ($usuario->grupo_usuario == 1 || $usuario->grupo_usuario == 2) { ?>
            <li class="dropdown <?php if ($menu === 'administrar') echo ' active'; ?>">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Administrar <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="<?php echo base_url() . 'usuarios'; ?>">Usuarios</a></li>
                <?php if ($usuario->grupo_usuario == 1) { ?>

                  <li><a href="<?php echo base_url() . 'general/grupos_usuarios'; ?>">Grupos de Usuarios</a></li>
                  <li><a href="<?php echo base_url() . 'general/status_citas'; ?>">Estatus de Usuarios</a></li>
                  <li><a href="<?php echo base_url() . 'general/motivos_citas'; ?>">Motivos de Citas</a></li>
                  <li><a href="<?php echo base_url() . 'general/status_citas'; ?>">Estatus de Citas</a></li>
                  <li><a href="<?php echo base_url() . 'general/status_pacientes'; ?>">Estatus de Pacientes</a></li>
                <?php } ?>
                <li><a href="<?php echo base_url() . 'general/referentes'; ?>">Referentes</a></li>
                <li><a href="<?php echo base_url() . 'general/diagnosticos'; ?>">Diagnosticos</a></li>
                <li><a href="<?php echo base_url() . 'general/especialidades'; ?>">Especialidades</a></li>
                <li><a href="<?php echo base_url() . 'general/turnos'; ?>">Turnos</a></li>
                <li><a href="<?php echo base_url() . 'general/estados'; ?>">Estados</a></li>
                <li><a href="<?php echo base_url() . 'municipios'; ?>">Municipios</a></li>
                <li><a href="<?php echo base_url() . 'parroquias'; ?>">Parroquias</a></li>
              </ul>
            </li>
          <?php } ?>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo $usuario->nombre . ' ' . $usuario->apellido; ?> <b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="<?php echo base_url() . 'usuarios/cambiar_clave'; ?>">Cambiar clave</a></li>
              <li class="divider"></li>
              <li><a href="<?php echo base_url() . 'logout' ?>">Salir</a></li>
            </ul>
          </li>
        </ul>
      </div>
    <?php } ?>
    <!-- /.navbar-collapse -->
  </div>
</nav>