
<div class="container">
	<div class="page-header"><h3>Registro de Usuarios</h3></div>
	<form role="form" id="form_usuario">
		<div class="row">
			<div class="form-group col-md-6">
				<label for="cedula">Cedula</label>
				<input type="text" class="form-control" name="cedula" placeholder="Cedula" required>
				<input type="hidden" name="id" value="">
			</div>
			<div class="form-group col-md-6">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
			</div>
			<div class="form-group col-md-6">
				<label for="apellido">Apellido</label>
				<input type="text" class="form-control" name="apellido" placeholder="Apellido" required>
			</div>
			<div class="form-group col-md-6">
				<label for="sexo">Sexo</label>
				<select class="form-control" name="sexo" required>
					<option value="">Sexos</option>
					<option value="F">Femenino</option>
					<option value="M">Masculino</option>
				</select>
			</div>
			<div class="form-group col-md-6">
				<label for="f_nacimiento">Fecha de Nacimiento</label>
				<input type="f_nacimiento" class="form-control" name="f_nacimiento" placeholder="dd-mm-yyyy" required>
			</div>
			<div class="form-group col-md-6">
				<label for="correo">Correo</label>
				<input type="email" class="form-control" name="correo" placeholder="Correo" required>
			</div>
			<div class="form-group col-md-6">
				<label for="telefeno">Telefono</label>
				<input type="text" class="form-control phone" name="telefono" placeholder="Telefono">
			</div>
			<div class="form-group col-md-6">
				<label for="clave">Clave</label>
				<input type="password" class="form-control" name="clave" placeholder="clave">
			</div>
		</div>
		<div class="row">
			<button type="submit" class="btn btn-primary" id="btn_guardar" data-loading-text="Guardando..."><span class="glyphicon glyphicon-save"></span> Guardar</button>
		</div>
	</form>
</div>
<script src="<?php echo base_url(); ?>media/js/fn_usuarios_nuevo.js"></script>
