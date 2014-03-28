
<form role="form" id="form_representante">
  <div class="container">
    <!--<div class="row">-->
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Representantes del Paciente'; ?></h3></div>
    <!--</div>-->
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <label for="parentesco">Parentesco</label>
        <select class="form-control" name="parentesco" required>
          <option value="">Parentescos</option>
          <?php
          foreach ($parentescos as $row) {
            if ($row->id == $paciente->sexo) {
              echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
            } else {
              echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
            }
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="cedula">Cedula</label>
        <input type="text" class="form-control" name="cedula" placeholder="Cedula" value="<?php echo $paciente->nombre; ?>">
      </div>
      <div class="form-group col-md-3">
        <label for="nombre">Nombre</label>
        <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
        <input type="hidden" name="id" value="<?php echo $paciente->id; ?>">
        <input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo $paciente->nombre; ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="apellido">Apellido</label>
        <input type="text" class="form-control" name="apellido" placeholder="Apellido" value="<?php echo $paciente->apellido; ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="sexo">Sexo</label>
        <select class="form-control" name="sexo" required>
          <option value="">Sexos</option>
          <?php
          foreach ($sexos as $row) {
            if ($row->id == $paciente->sexo) {
              echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
            } else {
              echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
            }
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="f_nacimiento">Fecha de Nacimiento</label>
        <input type="text" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" value="<?php echo $paciente->f_nacimiento; ?>">
      </div>
      <div class="form-group col-md-6">
        <label for="l_nacimiento">Lugar de Nacimiento</label>
        <input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento" value="<?php echo $paciente->l_nacimiento; ?>">
      </div>
      <div class="form-group col-md-3">
        <label for="grado_instruccion">Grado de Instrucción</label>
        <input type="text" class="form-control" name="grado_instruccion" placeholder="Grado de Instrucción" value="<?php echo $paciente->l_nacimiento; ?>" >
      </div>
      <div class="form-group col-md-3">
        <label for="ocupacion">Ocupación</label>
        <input type="text" class="form-control" name="ocupacion" placeholder="Ocupación" value="<?php echo $paciente->l_nacimiento; ?>" >
      </div>
      <div class="form-group col-md-12">
        <label for="direccion">Dirección de Residencia</label>
        <input type="text" class="form-control" name="direccion" placeholder="Dirección de Residencia" value="" required>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-primary" name="_guardar" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-save"></span> Guardar Representante</button>
      </div>
    </div>
  </div>
</form>

<script src="<?= base_url(); ?>media/js/fn_telefonos.js"></script>
