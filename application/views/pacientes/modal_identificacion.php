<div class="modal fade" id="editar_identificacion" tabindex="-1" role="dialog" aria-labelledby="editar_identificacion" aria-hidden="true">
	<div class="modal-dialog" style="width: 90% !important;">
		<div class="modal-content">
		<form role="form" id="form_identificacion">
			<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Editar Identificación</h4>
      </div>
      <div class="modal-body">
				<div class="row">
					<div class="form-group col-xs-3">
						<label for="historia">Historia</label>
						<input type="text" class="form-control positive-integer" name="historia" placeholder="Historia">
						<input type="hidden" name="id" value="">
					</div>
					<div class="form-group col-xs-3">
						<label for="f_ingreso">Fecha ingreso</label>
						<input type="text" class="form-control" name="f_ingreso" placeholder="dd-mm-yyyy" data-format="DD-MM-YYYY" >
					</div>
					<div class="form-group col-xs-3">
						<label for="status">Estatus</label>
						<select class="form-control" name="status" required>
							<option value="">Estatus</option>
							<?php
								foreach ($status_pacientes as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
				</div>
				<div class="row" id="row_identificacion">
					<div class="form-group col-xs-3">
						<label for="nombre">Nombre</label>
						<input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
					</div>
					<div class="form-group col-xs-3">
						<label for="apellido">Apellido</label>
						<input type="text" class="form-control" name="apellido" placeholder="Apellido" required>
					</div>
					<div class="form-group col-xs-3">
						<label for="sexo">Sexo</label>
						<select class="form-control" name="sexo" required>
							<option value="">Sexos</option>
							<?php
								foreach ($sexos as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
					<div class="form-group col-xs-3">
						<label for="f_nacimiento">Fecha de Nacimiento</label>
						<input type="text" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" required>
					</div>
					<div class="form-group col-xs-6">
						<label for="l_nacimiento">Lugar de Nacimiento</label>
						<input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento">
					</div>
					<div class="form-group col-xs-3">
						<label for="telefono1">Teléfono P.</label>
						<input type="text" class="form-control phone" name="telefono1" placeholder="0###-#######" required>
					</div>
					<div class="form-group col-xs-3">
						<label for="telefono2">Teléfono O.</label>
						<input type="text" class="form-control phone" name="telefono2" placeholder="0###-#######">
					</div>
					<div class="form-group col-xs-12">
						<label for="direccion">Dirección de Residencia</label>
						<input type="text" class="form-control" name="direccion" placeholder="Dirección de Residencia" required>
					</div>
					<div class="form-group col-xs-3">
						<label for="estado">Estado</label>
						<select class="form-control" name="estado" required>
							<option value="">Estados</option>
							<?php
								foreach ($estados as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
					<div class="form-group col-xs-3">
						<label for="municipio">Municipio</label>
						<select class="form-control" name="municipio" required>
							<option value="">Municipios</option>
						</select>
					</div>
					<div class="form-group col-xs-3">
						<label for="parroquia">Parroquia</label>
						<select class="form-control" name="parroquia" required>
							<option value="">Parroquias</option>
						</select>
					</div>
					<div class="form-group col-xs-12">
						<label for="direccion">Observaciones</label>
						<textarea class="form-control" name="observaciones" placeholder="Observaciones" rows="2"></textarea>
					</div>
					<div class="form-group col-xs-3">
						<label for="referido">Referido</label>
						<select class="form-control" name="referido">
							<?php
								foreach ($referentes as $row) {
									echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
								}
							?>
						</select>
					</div>
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary" name="btn_guardar" data-loading-text="Guardando...">
					<span class="glyphicon glyphicon-save"></span> Guadar Paciente</button>
      </div>
		</form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->