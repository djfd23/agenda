
<!-- Modal -->
<div class="modal fade" id="modal_cita_nueva" tabindex="-1" role="dialog" aria-labelledby="Crear Cita" aria-hidden="true">
	<div class="modal-dialog" style="width: 90% !important;">
		<div class="modal-content">
		<form role="form" id="form_cita_nueva">
			<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Crear Cita</h4>
      </div>
      <div class="modal-body">
				<div class="row" id="row_citas">
					<div class="form-group col-xs-4">
						<div class="form-group col-xs-12">
							<label for="fecha">Fecha</label>
							<input type="text" class="form-control" name="fecha" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" required>
							<input type="hidden" name="id" value="<?php echo $paciente->id;?>">
						</div>
						<div class="form-group col-xs-12">
							<label for="especialista">Especialista</label>
							<select class="form-control" name="especialista" required>
								<option value="">Especialistas</option>
								<?php
									foreach ($especialistas as $row) {
										echo '<option value="'.$row->id.'">'.$row->nombre.' '.$row->apellido.'('.$row->especialidad_nombre.')</option>';
									}
								?>
							</select>
						</div>
						<div class="form-group col-xs-12">
							<label for="motivo">Motivo</label>
							<select class="form-control" name="motivo" required>
								<option value="">Motivos</option>
								<?php
									foreach ($motivos as $row) {
										echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
									}
								?>
							</select>
						</div>
						<div class="form-group col-xs-12">
							<label for="observaciones">Observaciones</label>
							<textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="4"></textarea>
						</div>
					</div>
					<div class="form-group col-xs-8">
						<div class="table-responsive">
							<table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
								<thead>
									<tr class="active">
										<th class="col-xs-2">Hist</th><th class="col-xs-4">Nombre</th><th class="col-xs-2">Motivo</th><th class="col-xs-4">Referido</th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</div>
					</div>
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary" name="btn_guardar" data-loading-text="Guardando...">
			<span class="glyphicon glyphicon-save"></span> Guadar Cita</button>
      </div>
		</form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
