<div class="modal fade" id="editar_identificacion" tabindex="-1" role="dialog" aria-labelledby="editar_identificacion" aria-hidden="true">
  <div class="modal-dialog" style="width: 90% !important;">
    <div class="modal-content">
      <form role="form" id="form_identificacion">
        <input type="hidden" name="id" value="<?php echo $paciente->id; ?>">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Datos del Paciente</h4>
        </div>
        <div class="modal-body">
          <fieldset <?php if (is_numeric($paciente->historia) && $usuario->grupo_usuario == 4) echo 'disabled'; ?>>
            <div class="row">
              <?php
              if ($this->session->userdata('grupo_usuario') == 1 || $this->session->userdata('grupo_usuario') == 2) {
                echo '<div class="form-group col-md-3">
              <label for="historia">Historia</label>
              <input type="text" class="form-control positive-integer" name="historia" placeholder="# Historia" maxlength="7" value="' . $paciente->historia . '">
              </div>';
                echo '<div class="form-group col-md-3">
              <label for="f_ingreso">Fecha de Ingreso</label>
              <input type="fecha" class="form-control" name="f_ingreso" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" maxlength="10"';
                if (strtotime($paciente->f_ingreso))
                  echo ' value="' . date('d-m-Y', strtotime($paciente->f_ingreso)) . '"';
                echo '></div>';
              }
              ?>
              <div class="form-group col-md-3">
                <label for="status">Status</label>
                <select class="form-control" name="status" required>
                  <!--<option value="">Status</option>-->
                  <?php
                  foreach ($status_pacientes as $row) {
                    if ($row->id == $paciente->status)
                      echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                    else
                      echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                  }
                  ?>
                </select>
              </div>
              <div class="form-group col-md-3">
                <label for="f_status">Fecha de Status</label>
                <input type="fecha" class="form-control" name="f_status" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" maxlength="10"
                <?php
                if (strtotime($paciente->f_status))
                  echo ' value="' . date('d-m-Y', strtotime($paciente->f_status)) . '" ';
                ?>
                       required>
              </div>
            </div>
            <div class='row' id='row_identificacion'>
              <div class="form-group col-md-3">
                <label for="nombre">Nombre</label>
                <input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo $paciente->nombre; ?>" maxlength="40" required>
              </div>
              <div class="form-group col-md-3">
                <label for="apellido">Apellido</label>
                <input type="text" class="form-control" name="apellido" placeholder="Apellido" value="<?php echo $paciente->apellido; ?>" maxlength="40" required>
              </div>
              <div class="form-group col-md-3">
                <label for="sexo">Sexo</label>
                <select class="form-control" name="sexo" required>
                  <option value="">Sexos</option>
                  <?php
                  foreach ($sexos as $row) {
                    if ($row->id == $paciente->sexo)
                      echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                    else
                      echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                  }
                  ?>
                </select>
              </div>
              <div class="form-group col-md-3">
                <label for="f_nacimiento">Fecha de Nacimiento</label>
                <input type="fecha" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" maxlength="10"
                <?php
                if (strtotime($paciente->f_nacimiento))
                  echo 'value="' . date('d-m-Y', strtotime($paciente->f_nacimiento)) . '"';
                ?>
                       required>
              </div>
              <div class="form-group col-md-6">
                <label for="l_nacimiento">Lugar de Nacimiento</label>
                <input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento" value="<?php echo $paciente->l_nacimiento; ?>" maxlength="100" required>
              </div>
            </div>
          </fieldset>
          <div class="row" id="telefonos">
            <div class="form-group col-md-12"><label for="telefonos">Teléfonos</label>
              <button type="button" class="btn btn-primary btn-xs" name="_telefono">
                <span class="glyphicon glyphicon-plus"></span> Agregar</button>
            </div>
            <?php
            $telefonos = explode(',', $paciente->telefonos);
            if (count($telefonos) <= 1) {
              echo '<div class="form-group col-md-3 telefonos">' .
              '<input type="tel" class="form-control" name="telefonos[]" placeholder="codi-numero" value="' . $telefonos[0] . '" maxlength="15" required></div>';
            } else {
              foreach ($telefonos as $value) {
                echo '<div class="form-group col-md-3 telefonos">' .
                '<input type="tel" class="form-control" name="telefonos[]" placeholder="codi-numero" value="' . $value . '" maxlength="15" required>' .
                '<button type="button" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-minus"></span> Eliminar</button></div>';
              }
            }
            ?>
          </div>
          <div class="row">
            <div class="form-group col-md-12">
              <label for="direccion">Dirección de Residencia</label>
              <input type="text" class="form-control" name="direccion" placeholder="Dirección de Residencia" value="<?php echo $paciente->direccion; ?>" maxlength="200" required>
            </div>
            <div class="form-group col-md-3">
              <label for="estado">Estado</label>
              <select class="form-control" name="estado" required>
                <option value="">Estados</option>
                <?php
                foreach ($estados as $row) {
                  if ($row->id == $paciente->estado)
                    echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                  else
                    echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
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
                  if ($row->id == $paciente->municipio)
                    echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                  else
                    echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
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
                  if ($row->id == $paciente->parroquia)
                    echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                  else
                    echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-md-12">
              <label for="direccion">Observaciones</label>
              <textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="2"><?php echo $paciente->observaciones; ?></textarea>
            </div>
            <div class="form-group col-md-3">
              <label for="referido">Referido</label>
              <select class="form-control" name="referido">
                <?php
                foreach ($referentes as $row) {
                  if ($row->id == $paciente->referido)
                    echo '<option value="' . $row->id . '" selected>' . $row->nombre . '</option>';
                  else
                    echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
            <span class="glyphicon glyphicon-save"></span> Guadar Paciente</button>
        </div>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
