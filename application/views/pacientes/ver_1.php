<div class="container">

  <div class="row">
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo ucwords(strtolower($paciente->nombre) . ' ' . strtolower($paciente->apellido)); ?></h3></div>

    <ul id="myTab" class="nav nav-pills" style="background: #eee; margin-bottom: 10px; ">
      <li class="active"><a href="#identificacion">Identificación</a></li>
      <li><a href="#diagnostico">Diagnostico</a></li>
      <li><a href="#tabla_citas">Citas</a></li>
      <!--			<li><a href="#representantes">Representantes</a></li>
            <li><a href="#a_perinatales">Antecedentes Perinatales</a></li>
            <li><a href="#a_aborto">Antecedentes Aborto</a></li>
            <li><a href="#a_familiares">Antecedentes Familiares</a></li>-->
    </ul>

    <div class="tab-content">
      <div class="tab-pane active well" id="identificacion"><?php echo $identificacion; ?></div>
      <div class="tab-pane well" id="diagnostico"><?php echo $diagnostico; ?></div>
      <div class="tab-pane well" id="tabla_citas"><?php echo $tabla_citas; ?></div>
      <!--			<div class="tab-pane well" id="representantes">...</div>
            <div class="tab-pane well" id="a_perinatales">...</div>
            <div class="tab-pane well" id="a_aborto">...</div>
            <div class="tab-pane well" id="a_familiares">...</div>-->
    </div>

  </div>
</div>
<?php
echo $modal_nueva_cita;
echo $modal_editar_cita;
echo $modal_identificacion;
echo $modal_diagnosticos;
echo $modal_especialidades;
?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>

<script src="<?php echo base_url(); ?>media/js/fn_telefonos.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes.js"></script>

<!--<script src="<?php echo base_url(); ?>media/js/fn_citas_nuevas.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_diagnosticos.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_especialidades.js"></script>
-->
