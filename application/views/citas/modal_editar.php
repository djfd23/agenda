<div class="modal fade" id="modal_cita_editar" tabindex="-1" role="dialog" aria-labelledby="editar_cita" aria-hidden="true">
	<div class="modal-dialog" style="width: 90% !important;">
		<div class="modal-content">
		<form role="form" id="form_cita_editar">
			<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Editar Cita</h4>
      </div>
      <div class="modal-body">
				<div class="row" id="row_editar_citas">
					<div class="form-group col-xs-4">
						<label for="fecha">Fecha</label>
						<input type="text" class="form-control" name="fecha" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" disabled>
						<input type="hidden" name="id_cita">
					</div>
					<div class="form-group col-xs-4">
						<label for="especialista">Especialista</label>
						<select class="form-control" name="especialista" disabled>
							<option value="">Especialistas</option>
							<?php
								foreach ($especialistas as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.' '.$row->apellido.'('.$row->especialidad_nombre.')</option>';
								}
							?>
						</select>
					</div>
					<div class="form-group col-xs-4">
						<label for="motivo">Motivo</label>
						<select class="form-control" name="motivo" disabled>
							<option value="">Motivos</option>
							<?php
								foreach ($motivos as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
					<div class="form-group col-xs-4">
						<label for="status">Estatus</label>
						<select class="form-control" name="status" disabled>
							<option value="">Estatus</option>
							<?php
								foreach ($status as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
					<div class="form-group col-xs-4">
						<label for="turno">Turno</label>
						<input type="text" class="form-control" name="turno" placeholder="Turno" disabled>
					</div>
					<div class="form-group col-xs-12">
						<label for="observaciones">Observaciones</label>
						<textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="4"></textarea>
					</div>
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success" name="btn_guardar" data-loading-text="Guardando...">Guardar</button>
      </div>
		</form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->