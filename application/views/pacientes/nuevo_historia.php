<div class="container">
	<h3><?php echo 'Registro de Paciente'; ?></h3>
	
	<form role='form' style='margin-bottom: 10px;' id='form_pacientes'>
		<div class="row" id="row_pacientes">

			<div class="form-group col-xs-3">
				<label for="historia">Historia</label>
				<input type="text" class="form-control" name="historia" placeholder="#Historia" required>
			</div>
			<div class="form-group col-xs-3">
				<label for="f_ingreso">Fecha de Ingreso</label>
				<input type="text" class="form-control" name="f_ingreso" placeholder="dd-mm-aaaa" required>
			</div>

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
				<input type="text" class="form-control" name="f_nacimiento" placeholder="dd-mm-aaaa" required>
			</div>
			<div class="form-group col-xs-6">
				<label for="l_nacimiento">Lugar de Nacimiento</label>
				<input type="text" class="form-control" name="l_nacimiento" placeholder="Lugar de Nacimiento">
			</div>
			<div class="form-group col-xs-3">
				<label for="telefono1">Teléfono P.</label>
				<input type="text" class="form-control" name="telefono1" placeholder="0###-#######" required>
			</div>
			<div class="form-group col-xs-3">
				<label for="telefono2">Teléfono O.</label>
				<input type="text" class="form-control" name="telefono2" placeholder="0###-#######">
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
			<div class="form-group col-xs-3">
				<label for="status">Estatus</label>
				<select class="form-control" name="status" required>
					<option value="">Estatus</option>
					<?php
						foreach ($status as $row) {
							echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
						}
					?>
				</select>
			</div>
		</div>
		<a href="<?php echo base_url().'pacientes';?>" class="btn btn-default">
			<span class="glyphicon glyphicon-arrow-left"></span> Regresar</a>
		<button type="submit" class="btn btn-primary" id="btn_guardar" data-loading-text="Guardando...">
			<span class="glyphicon glyphicon-save"></span> Guadar Paciente</button>

	</form>
</div>

<script src="<?php echo base_url();?>media/js/fn_pacientes_nuevosh.js"></script>
