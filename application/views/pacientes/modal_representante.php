<div class="modal fade" id="representanteModal" tabindex="-1" role="dialog" aria-labelledby="representanteModal" aria-hidden="true">
  <div class="modal-dialog" style="width: 90% !important;">
    <div class="modal-content">
      <form role="form" id="form_representante">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Datos del Representante</h4>
        </div>
        <fieldset <?php if ($usuario->grupo_usuario == 3) echo 'disabled'; ?>>
        <div class="modal-body">
          <div class='row' id='row_identificacion'>
            <div class="form-group col-md-3">
              <label for="cedula">Cedula</label>
              <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
              <input type="hidden" name="representante"value="">
              <input type="hidden" name="representante1"value="">
              <input type="text" class="form-control" name="cedula" placeholder="Cedula" maxlength="15">
            </div>
            <div class="form-group col-md-3">
              <label for="nombre">Nombre</label>
              <input type="text" class="form-control" name="nombre" placeholder="Nombre" maxlength="40" required>
            </div>
            <div class="form-group col-md-3">
              <label for="apellido">Apellido</label>
              <input type="text" class="form-control" name="apellido" placeholder="Apellido" maxlength="40" required>
            </div>
            <div class="form-group col-md-3">
              <label for="sexo">Sexo</label>
              <select class="form-control" name="sexo" required>
                <option value="">Sexos</option>
                <?php
                foreach ($sexos as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-md-3">
              <label for="f_nacimiento">Fecha de Nacimiento</label>
              <input type="fecha" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" maxlength="10">
            </div>
            <div class="form-group col-md-6">
              <label for="l_nacimiento">Lugar de Nacimiento</label>
              <input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento" maxlength="100" >
            </div>
          </div>
          <div class="row">
            <div class="form-group col-md-12">
              <label for="direccion">Dirección de Residencia</label>
              <input type="text" class="form-control" name="direccion" placeholder="Dirección de Residencia" maxlength="200" >
            </div>
            <div class="form-group col-md-3">
              <label for="grado_instruccion">Grado de Instrucción</label>
              <input type="text" class="form-control" name="grado_instruccion" placeholder="Grado de Instruccion" maxlength="40" >
            </div>
            <div class="form-group col-md-3">
              <label for="ocupacion">Ocupación</label>
              <input type="text" class="form-control" name="ocupacion" placeholder="Ocupación" maxlength="40" >
            </div>
            <div class="form-group col-md-3">
              <label for="parentesco">Parentesco</label>
              <select class="form-control" name="parentesco" required>
                <option value="">Parentescos</option>
                <?php
                foreach ($parentescos as $row) {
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
            <span class="glyphicon glyphicon-save"></span> Guadar Representante</button>
        </div>
        </fieldset>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
