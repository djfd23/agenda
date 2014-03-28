<div class="container">

	<div class="row">

		<div class="well">
			<div class="row">
			<div class="col-xs-5">
				Nombre: <?php echo $paciente->nombre;?><br>
				Apellido: <?php echo $paciente->apellido;?><br>
				Sexo : <?php echo $paciente->sexo_nombre;?><br>
				Edad : <?php echo $paciente->edad;?><br>
				Fecha de Nacimiento : <?php echo date('d-m-Y',  strtotime($paciente->fecha_nacimiento));?><br>
				Lugar de Nacimiento : <?php echo $paciente->lugar_nacimiento;?><br>
			</div>
			<div class="col-xs-5">
				Dirección de Residencia : <?php echo $paciente->direccion.' <br>Estado '.$paciente->estado.
					', Municipio '.$paciente->municipio.', Parroquia '.$paciente->parroquia;?><br>
				Teléfono P. : <?php echo $paciente->telefono1;?><br>
				Teléfono O. : <?php echo $paciente->telefono2;?><br>
				Referido : <?php echo $paciente->referido_nombre;?><br>		
			</div>
			<div class="col-xs-12">
				Observaciones : <?php echo $paciente->observaciones;?><br>
			</div>									
			<div class="col-xs-12" style="margin-top: 10px;">
				<a href="<?php echo base_url().'pacientes/modificar/'.$paciente->id?>" class="btn btn-default">
					<span class="glyphicon glyphicon-edit"></span> Editar Paciente</a>
			</div>
			</div>
		</div>
	
	</div>

	<div class="row" style="margin-bottom: 10px;">
		<button type="button" class="btn btn-primary" id="btn_cita" data-toggle="modal" data-target="#myModal">
			<span class="glyphicon glyphicon-calendar"></span> Crear Cita</button>
	</div>
	
	<div class="row">
		<ul class="nav nav-tabs">
			<li class="active" id="l0"><a href="#">Citas para hoy</a></li>
			<li id="l1"><a href="#">Citas Programadas</a></li>
			<li id="l2"><a href="#">Citas Anteriores</a></li>
		</ul>

		<div class="table-responsive">
			<table class="table table-hover table-bordered table-condensed" id="tabla_citas2">
				<thead>
					<tr>
						<th class="col-xs-2">Fecha</th><th class="col-xs-1">Turno</th><th class="col-xs-4">Especialista</th>
						<th class="col-xs-2">Motivo</th><th class="col-xs-2">Estatus</th><th class="col-xs-1">Opciones</th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($citas as $row)
					{
						echo '<tr>'.
						'<td>'.$row->fecha.'</td>'.
						'<td>'.$row->turno.'</td>'.
						'<td>'.$row->especialista_nombre.'('.$row->especialidad_nombre.')'.'</td>'.
						'<td>'.$row->motivo_nombre.'</td>'.
						'<td>'.$row->status_nombre.'</td>'.
						'<td> '.
							' <button type="button" class="btn btn-xs" onclick="asignar_turno('.$row->id.');"><span class="glyphicon glyphicon-tag"></span></button>'.
							' <button type="button" class="btn btn-xs" onclick="get('.$row->id.');"><span class="glyphicon glyphicon-edit"></span></button>'.
							' <button type="button" class="btn btn-xs" onclick="suspender('.$row->id.');"><span class="glyphicon glyphicon-ban-circle"></span></button>'.
						'</td>'.
						'</tr>';
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php 
echo $modal_nuevo;
echo $modal_editar;
?>

<script src="<?php echo base_url();?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url();?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url();?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url();?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url();?>media/js/validaciones.js"></script>
<script src="<?php echo base_url();?>media/js/fn_pacientes_ver.js"></script>