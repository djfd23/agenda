<div class="">
	<div  id="formulario_fechas_general" class="row" style="margin-top: 20px;">
		<div class="form-group col-md-3">
			<label for="fecha_inicio_e">Fecha Inicio</label>
			<input type="text" class="form-control fecha" name="fecha_inicio_e" placeholder="dd-mm-aaaa">
		</div>
		<div class="form-group col-md-3">
			<label for="fecha_fin_e">Fecha Fin</label>
			<input type="text" class="form-control fecha" name="fecha_fin_e" placeholder="dd-mm-aaaa">
		</div>
		<div class="form-group col-md-1">
			<label style="color:#FFF;">Boton</label>
			<button class="form-control btn btn-primary" id="btn_generar" data-loading-text="Buscando..." onclick="get_estadisticas_especialidad();" >Buscar</button>
		</div>
	</div>
	<h4>Estadisticas por Especialidad <small>(Solo Atendidos)</small></h4>
	<table id="tabla_total_especialidades" class="table table-hover well ">
			<thead>
				<tr>
					<th>Especialidad</th>
					<th  style="text-align:center;">Total</th>
					<th  style="text-align:center;">Evaluaciones</th>
					<th  style="text-align:center;">Tratamientos</th>
					<th  style="text-align:center;">Reevaluaciones</th>
				</tr>
			 </thead>
			<tbody>
				<?php foreach ($total_especialidades as $row) { 
					if($row->total==NULL) $row->total=0;
					if($row->total_evaluacion==NULL) $row->total_evaluacion=0;
					if($row->total_tratamiento==NULL) $row->total_tratamiento=0;
					if($row->total_reevaluacion==NULL) $row->total_reevaluacion=0;
				?>
					<tr>
						<td> <?php echo $row->nombre; ?> </td>
						<td style="text-align:center;"><?php echo $row->total; ?></td>
						<td style="text-align:center;"><?php echo $row->total_evaluacion; ?></td>
						<td style="text-align:center;"><?php echo $row->total_tratamiento; ?></td>
						<td style="text-align:center;"><?php echo $row->total_reevaluacion; ?></td>
					</tr>
				<?php } ?>
			</tbody>
		</table>	
</div>
