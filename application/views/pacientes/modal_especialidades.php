<div class="modal fade" id="modal_especialidades" tabindex="-1" role="dialog" aria-labelledby="modal_especialidades" aria-hidden="true">
	<div class="modal-dialog" style="width: 80% !important;">
		<div class="modal-content">
			<form role="form" id="form_especialidades">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="myModalLabel">Editar Especialidades</h4>
				</div>
				<div class="modal-body">
					<div class="row">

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
							<button type="submit" class="btn btn-primary" name="btn_guardar" data-loading-text="Guardando...">
								<span class="glyphicon glyphicon-plus"></span> Agregar Especialidad</button>					
						</div>


						<div class="col-xs-12 table-responsive">
							<table class="table table-hover table-bordered table-condensed" id="tabla_especialidades">
								<thead>
									<tr>
										<th class="col-xs-6">Especialidad</th><th class="col-xs-4">Status</th><th class="col-xs-2">Eliminar</th>
									</tr>
								</thead>
								<tbody>
									<?php
									foreach ($especialidades_paciente as $row) {
										echo '<tr>' .
										'<td>' . $row->especialidad_nombre . '</td>' .
										'<td>' . $row->status_nombre . '</td>' .
										'<td> ' .
										' <button type="button" class="btn btn-xs btn-danger" onclick="especialidad_eliminar(' . $row->especialidad . ');"><span class="glyphicon glyphicon-minus"></span></button>' .
										'</td>' .
										'</tr>';
									}
									?>
								</tbody>
							</table>
						</div>


					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
				</div>
			</form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->