<div class="modal fade" id="modal_diagnosticos" tabindex="-1" role="dialog" aria-labelledby="modal_diagnosticos" aria-hidden="true">
	<div class="modal-dialog" style="width: 90% !important;">
		<div class="modal-content">
			<form role="form" id="form_diagnosticos">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="myModalLabel">Editar Diagnosticos</h4>
				</div>
				<div class="modal-body">
					<div class="row">

						<div class="form-group col-xs-3">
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
							<input type="text" class="form-control" name="diagnostico_nombre" placeholder="Nuevo Diagnostico" disabled>
						</div>
						<div class="form-group col-xs-3">
							<button type="submit" class="btn btn-primary" name="btn_guardar">
								<span class="glyphicon glyphicon-plus"></span> Agregar Diagnostico</button>					
						</div>


						<div class="col-xs-12 table-responsive">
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
										' <button type="button" class="btn btn-xs btn-danger" onclick="diagnostico_eliminar(' . $row->diagnostico . ');"><span class="glyphicon glyphicon-minus"></span></button>' .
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