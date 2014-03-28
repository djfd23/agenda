<div class="row">
  <form role="form" id="form_diagnosticos">
    <fieldset <?php if ($usuario->grupo_usuario == 3 && $usuario->especialidad !=1) echo 'disabled'; ?>>
      <div class="form-group col-xs-3">
        <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
        <select class="form-control" name="diagnostico" required>
          <option value="">Diagnosticos</option>
          <?php
          foreach ($diagnosticos as $row) {
            echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
          }
          ?>
          <option value="-100">+ Nuevo Diagnostico</option>
        </select>
      </div>
      <div class="form-group col-xs-3">
        <input type="text" class="form-control" name="nombre" placeholder="Nuevo Diagnostico" maxlength="40" disabled>
      </div>
      <div class="form-group col-xs-3">
        <button type="submit" class="btn btn-success">
          <span class="glyphicon glyphicon-plus"></span> Agregar Diagnostico</button>					
      </div>
    </fieldset>
  </form>

  <div class="col-xs-12 table-responsive" id="info_diagnosticos">
    <table class="table table-hover table-bordered table-condensed" id="tabla_diagnosticos">
      <thead>
        <tr>
          <th class="col-xs-10">Diagnostico</th><th class="col-xs-2">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($diagnosticos_paciente as $row) {
          echo '<tr>' .
          '<td>' . $row->diagnostico_nombre . '</td>' .
          '<td> ' .
          ' <button type="button" class="btn btn-xs btn-danger" onclick="diagnostico_eliminar(' . $row->diagnostico . ');"><span class="glyphicon glyphicon-minus-sign"></span></button>' .
          '</td>' .
          '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>