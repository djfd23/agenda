
<form role="form" id="form_identificacion">
  <div class="container">
    <div class="row">
      <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Administración de Pacientes'; ?></h3></div>
      <div class="form-group col-md-3">
        <label for="historia">Historia</label>
        <input type="text" class="form-control positive-integer" name="historia" placeholder="Historia" value="<?php echo set_value('historia'); ?>">
      </div>
      <div class="form-group col-md-3">
        <label for="f_ingreso">Fecha ingreso</label>
        <input type="text" class="form-control" name="f_ingreso" placeholder="dd-mm-yyyy" data-format="DD-MM-YYYY" value="<?php echo set_value('f_ingreso'); ?>">
      </div>
      <div class="form-group col-md-3">
        <label for="status">Estatus</label>
        <select class="form-control" name="status" required>
          <option value="">Estatus</option>
          <?php
          foreach ($status_pacientes as $row) {
            echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
    </div>
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <label for="nombre">Nombre</label>
        <input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo set_value('nombre'); ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="apellido">Apellido</label>
        <input type="text" class="form-control" name="apellido" placeholder="Apellido" value="<?php echo set_value('apellido'); ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="sexo">Sexo</label>
        <select class="form-control" name="sexo" required>
          <option value="">Sexos</option>
          <?php
          foreach ($sexos as $row) {
            echo '<option value="' . $row->id . '" ' . set_select(set_value('sexo'), $row->id, TRUE) . '>' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="f_nacimiento">Fecha de Nacimiento</label>
        <input type="text" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" value="<?php echo set_value('f_nacimiento'); ?>" required>
      </div>
      <div class="form-group col-md-6">
        <label for="l_nacimiento">Lugar de Nacimiento</label>
        <input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento" value="<?php echo set_value('l_nacimiento'); ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="telefono1">Teléfono P.</label>
        <input type="text" class="form-control phone" name="telefono1" placeholder="0###-#######" value="<?php echo set_value('telefono1'); ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="telefono2">Teléfono O.</label>
        <input type="text" class="form-control phone" name="telefono2" placeholder="0###-#######" value="<?php echo set_value('telefono2'); ?>">
      </div>
      <div class="form-group col-md-12">
        <label for="direccion">Dirección de Residencia</label>
        <input type="text" class="form-control" name="direccion" placeholder="Dirección de Residencia" value="<?php echo set_value('direccion'); ?>" required>
      </div>
      <div class="form-group col-md-3">
        <label for="estado">Estado</label>
        <select class="form-control" name="estado" required>
          <option value="">Estados</option>
          <?php
          foreach ($estados as $row) {
            echo '<option value="' . $row->id . '" ' . set_select(set_value('estado'), $row->id) . '>' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="municipio">Municipio</label>
        <select class="form-control" name="municipio" required>
          <option value="">Municipios</option>
          <?php
          foreach ($municipios as $row) {
            echo '<option value="' . $row->id . '" ' . set_select(set_value('municipio'), $row->id, TRUE) . '>' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="parroquia">Parroquia</label>
        <select class="form-control" name="parroquia" required>
          <option value="">Parroquias</option>
          <?php
          foreach ($parroquias as $row) {
            echo '<option value="' . $row->id . '" ' . set_select(set_value('parroquia'), $row->id, TRUE) . '>' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-md-12">
        <label for="direccion">Observaciones</label>
        <textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="2"><?php echo set_value('observaciones'); ?></textarea>
      </div>
      <div class="form-group col-md-3">
        <label for="referido">Referido</label>
        <select class="form-control" name="referido">
          <?php
          foreach ($referentes as $row) {
            echo '<option value="' . $row->id . '" ' . set_select(set_value('referido'), $row->id, TRUE) . '>' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="col-md-12">
        <button type="button" class="btn btn-default">Cerrar</button>
        <button type="submit" class="btn btn-primary" name="btn_guardar" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-save"></span> Guardar Paciente</button>
      </div>
    </div>

  </div>
</form>
