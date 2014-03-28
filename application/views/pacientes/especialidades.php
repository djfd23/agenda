<div class="row">
  <form role="form" id="form_especialidades">
    <fieldset <?php if ($usuario->grupo_usuario == 3 && $usuario->especialidad !=1) echo 'disabled'; ?>>
      <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
      <div class="form-group col-xs-3">
        <select class="form-control" name="especialidad" required>
          <option value="">Especialidad</option>
          <?php
          foreach ($especialidades as $row) {
            echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-xs-3">
        <select class="form-control" name="status" required>
          <option value="">Estatus</option>
          <?php
          foreach ($status_especialidades as $row) {
            echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
          }
          ?>
        </select>
      </div>
      <div class="form-group col-xs-3">
        <input type="fecha" class="form-control" name="f_status" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" maxlength="10" required>
      </div>
      <div class="form-group col-xs-3">
        <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-plus"></span> Agregar</button>					
      </div>
    </fieldset>
  </form>


  <div class="col-xs-12 table-responsive" id="info_especialidades">
    <table class="table table-hover table-bordered table-condensed" id="tabla_especialidades">
      <thead>
        <tr>
          <th class="col-xs-6">Especialidad</th><th class="col-xs-2">Status</th><th class="col-xs-2">Fecha</th><th class="col-xs-2">Opciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($especialidades_paciente as $row) {
          echo '<tr>' .
          '<td>' . $row->especialidad_nombre . '</td>' .
          '<td>' . $row->status_nombre . '</td>' .
          '<td>' . $row->f_status . '</td>' .
          '<td> ' .
          ' <button type="button" class="btn btn-xs btn-danger" onclick="especialidad_eliminar(' . $row->especialidad . ');"><span class="glyphicon glyphicon-minus-sign"></span></button>' .
          '</td>' .
          '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
