<div class="modal fade" id="hermanosModal" tabindex="-1" role="dialog" aria-labelledby="hermanosModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form role="form" id="form_hermanos">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Datos del Hermano</h4>
        </div>
        <fieldset <?php if ($usuario->grupo_usuario == 3) echo 'disabled'; ?>>
        <div class="modal-body">
          <div class='row'>
            <div class="form-group col-md-3">
              <label for="edad">Edad</label>
              <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
              <input type="hidden" name="id"value="">
              <input type="text" class="form-control positive-integer" name="edad" placeholder="Edad" maxlength="3">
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
            <div class="form-group col-md-6">
              <label for="sano">Sano</label>
              <input type="text" class="form-control" name="sano" placeholder="Sano" maxlength="40" >
            </div>
            <div class="form-group col-md-12">
              <label for="patologia">Patología</label>
              <input type="text" class="form-control" name="patologia" placeholder="Patologia" maxlength="100" >
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
            <span class="glyphicon glyphicon-save"></span> Guadar Hermano</button>
        </div>
        </fieldset>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
