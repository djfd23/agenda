<div class="container well" style="margin-top: 40px;">
	<h2>Estadisticas</h2>

	<ul id="myTab" class="nav nav-tabs">
		<li class="active"><a href="#general" data-toggle="tab">General</a></li>
		<li class=""><a href="#especialidad" data-toggle="tab">Especialidad</a></li>
	</ul>
	
	<div id="myTabContent" class="tab-content">
		<div class="tab-pane fade active in" id="general">
			<?php echo $general; ?>
		</div>
		<div class="tab-pane fade" id="especialidad">
			<?php echo $especialidades; ?>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url();?>media/js/jquery_mask.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>media/js/fn_estadisticas.js"></script>