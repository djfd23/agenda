<?php
echo '<script type="text/javascript">'
. 'var grupo_usuario = '.$usuario->grupo_usuario.';'
. '</script>';
?>
<div class="container">

  <div class="row">
    <div class="page-header" style="margin-top: 0px;">
      <h3><?php
        echo ucwords(strtolower($paciente->nombre) . ' ' . strtolower($paciente->apellido));
        if (is_numeric($paciente->historia))
          echo " # $paciente->historia";
        ?>
      </h3></div>

    <ul id="myTab" class="nav nav-pills" style="background: #eee; margin-bottom: 10px; ">
      <li class="active"><a href="#identificacion">Identificación</a></li>
        <li><a href="#representantes_tab">Representantes</a></li>
      <?php if (is_numeric($paciente->historia) && $this->session->userdata('grupo_usuario') != 4) { ?>
        <li><a href="#especialidades_tab">Especialidades</a></li>
        <li><a href="#diagnosticos_tab">Diagnosticos</a></li>
        <li><a href="#antecedentes_tab">Antecedentes</a></li>
      <?php } ?>
        <li><a href="#historial_tab">Historial</a></li>
      <li><a href="#citas">Citas</a></li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane active well" id="identificacion"><?php echo $identificacion; ?></div>
        <div class="tab-pane well" id="representantes_tab"><?php echo $representantes_tab; ?></div>
      <?php if (is_numeric($paciente->historia) && $this->session->userdata('grupo_usuario') != 4) { ?>
        <div class="tab-pane well" id="especialidades_tab"><?php echo $especialidades_tab; ?></div>
        <div class="tab-pane well" id="diagnosticos_tab"><?php echo $diagnosticos_tab; ?></div>
        <div class="tab-pane well" id="antecedentes_tab"><?php echo $antecedentes_tab; ?></div>
      <?php } ?>
        <div class="tab-pane well" id="historial_tab"><?php echo $historial_tab; ?></div>
      <div class="tab-pane well" id="citas"><?php echo $tabla_citas; ?></div>
    </div>

  </div>
</div>
<?php
echo $modal_identificacion;
echo $modal_cita;
  echo $modal_representante;
if (is_numeric($paciente->historia) && $this->session->userdata('grupo_usuario') != 4) {
  echo $modal_hermanos;
}
?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>

<script src="<?php echo base_url(); ?>media/js/fn_telefonos.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_citas_nuevas.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_representantes.js"></script>

<?php if (is_numeric($paciente->historia) && $this->session->userdata('grupo_usuario') != 4) { ?>
  <script src="<?php echo base_url(); ?>media/js/fn_pacientes_diagnosticos.js"></script>
  <script src="<?php echo base_url(); ?>media/js/fn_pacientes_especialidades.js"></script>
  <script src="<?php echo base_url(); ?>media/js/fn_pacientes_hermanos.js"></script>
  <script src="<?php echo base_url(); ?>media/js/fn_pacientes_antecedentes.js"></script>
<?php
}
