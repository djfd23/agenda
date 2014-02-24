	<div class="row">
		<form class="form-horizontal" role="form">
		<div class="col-xs-4">
			<?php if (is_numeric($paciente->historia)) { ?>
			<div class="form-group">
				<label class="col-sm-4 control-label">Historia</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->historia;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Fecha Ingreso</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->fecha_ingreso;?></p>
				</div>
			</div>
			<?php } ?>
			<div class="form-group">
				<label class="col-sm-4 control-label">Estatus</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->status;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Nombre</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->nombre;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Apellido</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->apellido;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Sexo</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->sexo_nombre;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Edad</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->edad;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">F. Nacimiento</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo date('d-m-Y',  strtotime($paciente->fecha_nacimiento));?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Referido</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->referido_nombre;?></p>
				</div>
			</div>
		</div>

		<div class="col-xs-8">
			<div class="form-group">
				<label class="col-sm-4 control-label">Teléfono P.</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->telefono1;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Teléfono O.</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->telefono2;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">L. Nacimiento</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->lugar_nacimiento;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Dirección</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->direccion;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Estado</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->estado;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Municipio</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->municipio;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Parroquia</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->parroquia;?></p>
				</div>
			</div>
			<div class="form-group">
				<label class="col-sm-4 control-label">Observaciones</label>
				<div class="col-sm-8">
					<p class="form-control-static"><?php echo $paciente->observaciones;?></p>
				</div>
			</div>
		</div>
		</form>

	<div class="col-xs-12" style="margin-top: 10px;">
		<button class="btn btn-default" data-toggle="modal" data-target="#editar_identificacion">
			<span class="glyphicon glyphicon-edit"></span> Editar Paciente</button>
	</div>
</div>
