<div class="row">
	<div class="col-xs-12">
		<p><b>Diagnostico: </b>
			<?php
			$texto = '';
			foreach ($diagnosticos_paciente as $row) {
				$texto .= strlen($texto) > 1 ? ', ' : '';
				$texto .= "$row->diagnostico_nombre";
			}
			echo $texto;
			?></p>

		<p><b>Especialidades: </b>
			<?php
			$texto = '';
			foreach ($especialidades_paciente as $row) {
				$texto .= strlen($texto) > 1 ? ', ' : '';
				$texto .= "$row->especialidad_nombre ($row->status_nombre)";
			}
			echo $texto;
			?></p>
	</div>
	<div class="col-xs-12" style="margin-bottom: 10px;">
		<button class="btn btn-default" data-toggle="modal" data-target="#modal_diagnosticos">
			<span class="glyphicon glyphicon-edit"></span> Editar Diagnostico</button>
		<button class="btn btn-default" data-toggle="modal" data-target="#modal_especialidades">
			<span class="glyphicon glyphicon-edit"></span> Editar Especialidades</button>
	</div>
</div>