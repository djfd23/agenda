
<form role="form" id="form_especialidades">
  <div class="container">
    <!--<div class="row">-->
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Especialidades del Paciente'; ?></h3></div>
    <!--</div>-->
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-6">
        <label for="especialidades_asociadas">Especialidades Asociadas</label>
        <input type="hidden" name="paciente" value="<?=$paciente->id;?>">
        <select multiple class="form-control input-lg" name="especialiades_asociadas" style="height: 200px;">
          <?php
          foreach ($referentes as $row) {
            if ($row->id == $paciente->sexo) {
              echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
            } else {
              echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
            }
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-6">
        <label for="especialidades_disponibles">Especialidades Disponibles</label>
        <select multiple class="form-control input-lg" name="especialiades_disponibles" style="height: 200px;">
          <?php
          foreach ($estados as $row) {
            if ($row->id == $paciente->sexo) {
              echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
            } else {
              echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
            }
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-6">
        <button type="button" class="btn btn-warning pull-right" name="_eliminar">
          <span class="glyphicon glyphicon-arrow-right"></span></button>
      </div>
      <div class="form-group col-md-6">
        <button type="button" class="btn btn-success" name="_agregar">
          <span class="glyphicon glyphicon-arrow-left"></span></button>
      </div>
      <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
      <input type="hidden" name="id" value="<?php echo $paciente->id; ?>">
    </div>
  </div>
</form>

<script src="<?= base_url(); ?>media/js/fn_telefonos.js"></script>
