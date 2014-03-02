
<form role="form" id="form_diagnosticos">
  <div class="container">
    <!--<div class="row">-->
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Diagnosticos del Paciente'; ?></h3></div>
    <!--</div>-->
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-6 col-md-offset-6">
        <input type="search" class="form-control" name="_buscar" placeholder="Buscar Diagnostico">
      </div>
      <div class="form-group col-md-6">
        <label for="diagnosticos_asociados">Diagnosticos Asociados</label>
        <select multiple class="form-control input-lg" name="diagnosticos_asociados" style="height: 300px;">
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
        <label for="diagnosticos_disponibles">Diagnosticos Disponibles</label>
        <select multiple class="form-control input-lg" name="diagnosticos_disponibles" style="height: 300px;">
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
        <button type="button" class="btn btn-primary" name="_nuevo" data-toggle="modal" data-target="#generalModal">
          <span class="glyphicon glyphicon-plus"></span> Nuevo Diagnostico</button>
      </div>
      <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
      <input type="hidden" name="id" value="<?php echo $paciente->id; ?>">
    </div>
  </div>
</form>
<?php echo $modal_diagnostico;?>
<script src="<?= base_url(); ?>media/js/fn_diagnosticos.js"></script>
