<div class="">
	<div  id="formulario_fechas_general" class="row" style="margin-top: 20px;">
		<div class="form-group col-md-3">
			<label for="fecha_inicio">Fecha Inicio</label>
			<input type="text" class="form-control fecha" name="fecha_inicio" placeholder="dd-mm-aaaa">
		</div>
		<div class="form-group col-md-3">
			<label for="fecha_fin">Fecha Fin</label>
			<input type="text" class="form-control fecha" name="fecha_fin" placeholder="dd-mm-aaaa">
		</div>
		<div class="form-group col-md-1">
      
			<button style="margin-top: 25px;" class="form-control btn btn-primary" id="btn_generar" data-loading-text="Buscando..." onclick="get_estadisticas_generales();" >Buscar</button>
		</div>
	</div>
	<div class="row-fluid">
		<div class="col-lg-4" style="padding: 5px;">
			<h4>Valores Generales</h4>
			<table class="table table-hover well ">
				<tr><td>Numero de citas generadas</td><td><span id="total_citas" class="label label-default" style="font-size:15px;"><?php echo $total_citas->total;?></span></td></tr>
				<tr><td>Numero de pacientes atendidos</td><td><span id="total_pacientes" class="label label-default" style="font-size:15px;"><?php echo $total_pacientes->total;?></span></td></tr>
			</table>
		</div>
		<div class="col-lg-4" style="padding: 5px;">
			<h4>Por Motivo</h4>
			<table id="tabla_total_general_motivo" class="table table-hover well ">
				<?php foreach ($total_general_motivo as $row) { ?>
					<tr>
						<td> <?php echo $row->nombre_motivo; ?> </td>
            <td><span class="label label-default" style="font-size:15px;"> <?php echo is_numeric($row->total)? $row->total: '0' ; ?></span> </td>
					</tr>
				<?php } ?>
			</table>
		</div>
		<div class="col-lg-4" style="padding: 5px;">
			<h4>Por Estatus</h4>
			<table id="tabla_total_general_status" class="table table-hover well ">
				<?php foreach ($total_general_status as $row) { 
					if($row->total==NULL) $row->total=0;
				?>
					<tr>
						<td> <?php echo $row->nombre_status; ?> </td>
						<td><span class="label label-default" style="font-size:15px;"> <?php echo $row->total; ?></span> </td>
					</tr>
				<?php } ?>
			</table>
		</div>
	</div>
	<table id="tabla_total_general_motivo_status" class="table table-hover well ">
			<thead>
				<tr>
					<th>Motivo</th>
					<th  style="text-align:center;">Inasistente</th>
					<th  style="text-align:center;">Suspendidos</th>
					<th  style="text-align:center;">Asistidos</th>
				</tr>
			 </thead>
			<tbody>
				<?php foreach ($total_general_motivo_status as $row) { 
					if($row->total_inasistente==NULL) $row->total_inasistente=0;
					if($row->total_suspendida==NULL) $row->total_suspendida=0;
					if($row->total_atendido==NULL) $row->total_atendido=0;
				?>
					<tr>
						<td> <?php echo $row->nombre; ?> </td>
						<td style="text-align:center;"><?php echo $row->total_inasistente; ?></td>
						<td style="text-align:center;"><?php echo $row->total_suspendida; ?></td>
						<td style="text-align:center;"><?php echo $row->total_atendido; ?></td>
					</tr>
				<?php } ?>
			</tbody>
		</table>	
</div>
