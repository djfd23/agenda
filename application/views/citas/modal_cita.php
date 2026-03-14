
<!-- Modal -->
<div class="modal fade" id="citaModal" tabindex="-1" role="dialog" aria-labelledby="Crear Cita" aria-hidden="true">
  <div class="modal-dialog" <?php if ($v_pacientes == 1) echo 'style="width: 90% !important;"'; ?>>
    <div class="modal-content">
      <form role="form" id="form_cita">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Datos de la Cita</h4>
        </div>
        <div class="modal-body">

          <div class="row">

            <?php
            if ($v_pacientes == 1)
              echo '<div class="form-group col-md-4" id="formulario">';
            else
              echo '<div class="form-group col-md-12" id="formulario">';
            ?>

            <div class="form-group col-md-12">
              <label for="fecha">Fecha</label>
              <input type="text" class="form-control" name="fecha" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" required>
              <input type="hidden" name="paciente" value="<?php if (isset($paciente->id)) echo $paciente->id; ?>">
              <input type="hidden" name="id" value="">
              <input type="hidden" name="status" value="1">
            </div>
            <div class="form-group col-md-12">
              <label for="especialista">Especialista</label>
              <?php
              if (is_numeric($usuario->especialidad))
                echo '<input type="hidden" name="especialista" value="' . $usuario->id . '">';
              echo '<input type="hidden" name="grupo_usuario" value="' . $usuario->grupo_usuario . '">';  
              ?>
              <select class="form-control" name="especialista" required <?php if (is_numeric($usuario->especialidad) && $usuario->especialidad != 9) echo 'disabled'; ?>>
                <option value="">Especialistas</option>
                <?php
                foreach ($especialistas as $row) {
                  //if ($row->especialidad == 8) //Si es una trabajadora social continuo
                    //continue;
                  if ((is_numeric($usuario->especialidad) && $usuario->especialidad != 9) && $usuario->id == $row->id) {
                    echo '<option value="' . $row->id . '" selected>' . $row->nombre . ' ' . $row->apellido . '(' . $row->especialidad_nombre . ')</option>';
                  } else
                    echo '<option value="' . $row->id . '">' . $row->nombre . ' ' . $row->apellido . '(' . $row->especialidad_nombre . ')</option>';
                }
                  /*if ($usuario->especialidad == 8) {
                    echo '<option value="" selected>Trabajo Social</option>';
                  } else{
                    echo '<option value="16">Trabajo Social</option>';
                  }*/
                ?>
              </select>
            </div>
            <div class="form-group col-md-12">
              <label for="motivo">Motivo</label>
              <select class="form-control" name="motivo" required>
                <option value="">Motivos</option>
                <?php
                foreach ($motivos as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <?php if ($usuario->grupo_usuario <= 2){?>
            <div class="form-group col-md-12">
              <label for="status">Status</label>
              <select class="form-control" name="status" required>
                <option value="">Status</option>
                <?php
                foreach ($status as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-md-12">
              <label for="turno">Turno</label>
              <input class="form-control" type="text" name="turno" placeholder="Turno"/>
            </div>
            <?php } ?>
            <div class="form-group col-md-12">
              <label for="observaciones">Observaciones</label>
              <textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="4"></textarea>
            </div>
          </div>
          <?php if ($v_pacientes == 1) { ?>
            <div class="form-group col-md-8" id="tabla">
              <div class="table-responsive">
                <table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
                  <thead>
                    <tr class="active">
                      <th class="col-md-2">Hist</th><th class="col-md-4">Nombre</th><th class="col-md-2">Motivo</th><th class="col-md-4">Referido</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
          <?php } ?>
        </div>
    </div>
    <div class="modal-footer">
      <?php
      if ($v_pacientes == 0)
        echo '<button type="button" class="btn btn-danger pull-left" name="_suspender" id="_suspender">Suspender</button>';
      ?>

      <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
        <span class="glyphicon glyphicon-save"></span> Guadar Cita</button>
    </div>
    </form>
  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
