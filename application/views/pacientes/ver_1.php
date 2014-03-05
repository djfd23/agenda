<div class="container">

	<div class="row">
		<div class="page-header" style="margin-top: 0px;"><h3><?php echo ucwords(strtolower($paciente->nombre) . ' ' . strtolower($paciente->apellido)); ?></h3></div>

		<ul id="myTab" class="nav nav-pills" style="background: #eee; margin-bottom: 10px; ">
			<li class="active"><a href="#identificacion">Identificación</a></li>
			<li><a href="#diagnostico">Diagnostico</a></li>
			<!--			<li><a href="#representantes">Representantes</a></li>
						<li><a href="#a_perinatales">Antecedentes Perinatales</a></li>
						<li><a href="#a_aborto">Antecedentes Aborto</a></li>
						<li><a href="#a_familiares">Antecedentes Familiares</a></li>-->
		</ul>

		<div class="tab-content">
			<div class="tab-pane active well" id="identificacion"><?php echo $identificacion; ?></div>
			<div class="tab-pane well" id="diagnostico"><?php echo $diagnostico; ?></div>
			<!--			<div class="tab-pane well" id="representantes">...</div>
						<div class="tab-pane well" id="a_perinatales">...</div>
						<div class="tab-pane well" id="a_aborto">...</div>
						<div class="tab-pane well" id="a_familiares">...</div>-->
		</div>

	</div>

	<div class="row" style="margin-bottom: 10px;">
		<button type="button" class="btn btn-primary" id="btn_cita" data-toggle="modal" data-target="#modal_cita_nueva">
			<span class="glyphicon glyphicon-calendar"></span> Crear Cita</button>
	</div>

	<div class="row" id="row_citas_info">
		<ul class="nav nav-tabs">
			<li class="active" id="l0"><a href="#">Citas para hoy</a></li>
			<li id="l1"><a href="#">Citas Programadas</a></li>
			<li id="l2"><a href="#">Citas Anteriores</a></li>
		</ul>

		<div class="table-responsive">
			<table class="table table-hover table-bordered table-condensed" id="tabla_citas_paciente">
				<thead>
					<tr class="active">
						<th class="col-xs-2">Fecha</th><th class="col-xs-1">Turno</th><th class="col-xs-4">Especialista</th>
						<th class="col-xs-2">Motivo</th><th class="col-xs-2">Estatus</th><th class="col-xs-1">Opciones</th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($citas as $row) {
						echo '<tr>' .
						'<td align="center">' . $row->fecha . '</td>' .
						'<td align="center">' . $row->turno . '</td>' .
						'<td>' . $row->especialista_nombre . '(' . $row->especialidad_nombre . ')' . '</td>' .
						'<td>' . $row->motivo_nombre . '</td>' .
						'<td>' . $row->status_nombre . '</td>' .
						'<td> ';
						if (!is_numeric($row->turno))
							echo' <button type="button" class="btn btn-xs btn-success" onclick="citas_asignar_turno(' . $row->id . ');"><span class="glyphicon glyphicon-tag"></span></button>';
						echo ' <button type="button" class="btn btn-xs" onclick="citas_get(' . $row->id . ');"><span class="glyphicon glyphicon-edit"></span></button>' .
						' <button type="button" class="btn btn-xs btn-danger" onclick="citas_eliminar(' . $row->id . ');"><span class="glyphicon glyphicon-ban-circle"></span></button>' .
						'</td>' .
						'</tr>';
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php
echo $modal_nueva_cita;
echo $modal_editar_cita;
echo $modal_identificacion;
echo $modal_diagnosticos;
echo $modal_especialidades;
?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_citas_nuevas.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_diagnosticos.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_especialidades.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_pacientes_nuevos.js"></script>
<script src="<?= base_url(); ?>media/js/fn_telefonos.js"></script>
