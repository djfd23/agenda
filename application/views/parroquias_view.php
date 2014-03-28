<div class="container">
	<div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Administración de Parroquias'; ?></h3></div>
	
	<form class='form-inline' role='form' style='margin-bottom: 10px;' id='form_buscar'>

		<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
		<span class="glyphicon glyphicon-plus-sign"></span> Agregar Parroquia</button>

		<div class='form-group'>
			<label class='sr-only'>Límite</label>
			<select class='form-control' id='limit'>
				<?php
					foreach ($limites as $row) {
						echo '<option value="'.$row->nombre.'">'.$row->nombre.'</option>';
					}
				?>
			</select>
		</div>
		<div class='form-group'>
			<label class='sr-only'>Estado</label>
			<select class='form-control' id='estado'>
				<option value='0'>Estados</option>
				<?php
					foreach ($estados as $row) {
						echo '<option value="'.$row->id.'">'.$row->nombre.'</option>';
					}
				?>
			</select>
		</div>
		<div class='form-group'>
			<label class='sr-only'>Municipio</label>
			<select class='form-control' id='municipio'>
				<option value='0'>Municipios</option>
			</select>
		</div>
		<div class='form-group'>
			<label class='sr-only'>Buscar </label>
			<input type='text' class='form-control' id='buscar' placeholder='Buscar'>
		</div>
		<button type="submit" class="btn btn-default" id='btn_buscar' data-loading-text="Buscando..."><span class="glyphicon glyphicon-search"></span> Buscar</button>
	</form>
			
	<div class="table-responsive">
		<table class="table table-hover table-bordered" id="tabla_parroquias">
			<thead>
				<tr><th class="col-xs-2">Id</th><th class="col-xs-8">Nombre</th><th class="col-xs-2">Opciones</th></tr>
			</thead>
			<tbody>
				<?php foreach ($lista as $row){?>
				<tr>
					<td><?php echo $row->id; ?></td>
					<td><?php echo $row->nombre; ?></td>
					<td>
						<button type="button" class="btn btn-xs" onclick="get(<?php echo $row->id; ?>);"><span class="glyphicon glyphicon-edit"></span></button>
						<button type="button" class="btn btn-xs" onclick="eliminar(<?php echo $row->id; ?>);"><span class="glyphicon glyphicon-minus-sign"></span></button>
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>



<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
		<form role="form" id="form_guardar">
			<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Parroquia</h4>
      </div>
      <div class="modal-body">
					<div class="form-group">
						<label for="id">Id</label>
						<input type="text" class="form-control" name="id" placeholder="id" disabled="disabled">
					</div>
					<div class="form-group">
						<label for="nombre">Nombre</label>
						<input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre" required>
					</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary" id="btn_guardar" data-loading-text="Guardando...">Guardar</button>
      </div>
		</form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script src="<?php echo base_url();?>media/js/fn_parroquias.js"></script>
