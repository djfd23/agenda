<div class="container" >
	<div class="page-header" style="margin-top: 0px;">
    <h3><span class="glyphicon glyphicon-calendar"></span>
      Hola <?php echo $this->session->userdata('nombre').' '. $this->session->userdata('apellido');?>, estos son tus pacientes del día 
      </h3></div>
	<div class="table-responsive">
		
		<table class="table table-hover table-bordered table-condensed" id="tabla_citas_especialista">
			<thead>
				<tr class="active">
					<th class="col-xs-1">Turno</th><th class="col-xs-1">Hist</th><th class="col-xs-3">Paciente</th><th class="col-xs-3">Diagnostico</th>
					<th class="col-xs-1">Motivo</th><th class="col-xs-2">Referido</th><th class="col-xs-1">Opciones</th>
				</tr>
			</thead>
			<tbody>
			<?php
			foreach ($citas as $row) {
				$cadena = "<tr>";
				$cadena .= "<td>$row->turno</td><td>$row->historia</td><td>$row->paciente_nombre</td><td>$row->diagnostico</td>".
					"<td>$row->motivo_nombre</td><td>$row->referido_nombre</td>".
					"<td>";
					if (is_numeric($row->turno))
						$cadena .= '<a class="btn btn-xs btn-success" href="'.  base_url().'citas/atender/'.$row->id.'" title="Atender Cita"> <span class="glyphicon glyphicon-ok"> </span></a> ';
					$cadena .= '<a class="btn btn-xs btn-info" href="'.  base_url().'pacientes/ver/'.$row->paciente.'" title="Ver datos del Paciente"> <span class="glyphicon glyphicon-info-sign"></span></a> ';
					$cadena .= '<button type="button" class="btn btn-xs btn-danger" onclick="suspender_cita(' . $row->id . ');" title="Suspender Cita"> <span class="glyphicon glyphicon-remove"></span></button> ';
				
				$cadena .= "</td></tr>";
				echo $cadena;
			}
			?>
				
			</tbody>
		</table>
	</div>

</div>
<?php echo $modal_cita; ?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_citas.js"></script>
