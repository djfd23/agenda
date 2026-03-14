<div class="container">
  <div class="row">
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Administración de Pacientes'; ?></h3></div>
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
      </div>
      <button type="submit" class="btn btn-default" id="btn_buscar" data-loading-text="Buscando..."><span class="glyphicon glyphicon-search"></span> Buscar</button>
    </form>

    <div class="table-responsive">
      <table class="table table-hover table-bordered" id="tabla_pacientes">
        <thead>
          <tr class="active"><th>Historia</th><th>Nombre</th><th >F. Nacimiento</th>
            <th>Teléfonos</th><th>Observaciones</th><th>Estatus</th></tr>
        </thead>
        <tbody>
          <?php foreach ($lista as $row) { ?>
            <tr href="<?php echo base_url() . 'pacientes/ver/' . $row->id; ?>">
              <td><?php echo $row->historia; ?></td>
              <td><?php echo $row->nombre . ' ' . $row->apellido; ?></td>
              <td><?php echo $row->f_nacimiento; ?></td>
              <td><?php echo $row->telefono; ?></td>
              <td><?php echo $row->observaciones; ?></td>
              <td><?php switch ($row->status) {
                case 1:
                  echo '<span class="label label-success">Activo</span>';
                  break;
                case 2:
                  echo '<span class="label label-default">Inactivo</span>';
                  break;
                case 4:
                  echo '<span class="label label-danger">Cierre Definitivo</span>';
                  break;
                case 5:
                  echo '<span class="label label-warning">Alta Temporal</span>';
                  break;
              } ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <?php echo $enlaces; ?>
    </div>
  </div>
</div>
<?php echo $modal_identificacion; ?>

<script> var referido = <?php echo $referido; ?></script>
<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>

<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_buscar.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_telefonos.js"></script>
