<div class="container" >
	<div class="page-header" style="margin-top: 0px;"><h3>Citas por Especialista</h3></div>
	<form id="form_buscar">
		<div class="row" style="margin-top: 10px;">
			<div class="form-group col-xs-3">
				<label for="especialista">Especialista</label>
				<select class="form-control" name="especialista" required>
					<option value="">Especialistas</option>
					<?php
					foreach ($especialistas as $row) {
						echo '<option value="' . $row->id . '">' . $row->nombre . ' ' . $row->apellido . '(' . $row->especialidad_nombre . ')</option>';
					}
					?>
				</select>
			</div>
			<div class="form-group col-xs-3">
				<label for="fecha">Fecha</label>
				<input type="text" class="form-control" name="fecha" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" value="<?php echo date('d-m-Y'); ?>" required>
				<input type="hidden" name="hoy" value="<?php echo date('d-m-Y'); ?>">
			</div>
		</div>

	</form>

	<div class="table-responsive">
		<table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
			<thead>
				<tr class="active">
					<th class="col-xs-1">Turno</th><th class="col-xs-1">Hist</th><th class="col-xs-3">Paciente</th><th class="col-xs-2">Motivo</th>
					<th class="col-xs-2">Referido</th><th class="col-xs-1">Estatus</th><th class="col-xs-1">Opciones</th>
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
	</div>

</div>
<?php echo $modal_editar_cita; ?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_citas.js"></script>
