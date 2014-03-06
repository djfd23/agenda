<div class="container">
  <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Administración de Usuarios'; ?></h3></div>
  <form class='form-inline' role='form' style='margin-bottom: 10px;' id='form_buscar'>

    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#usuarioModal">
      <span class="glyphicon glyphicon-plus-sign"></span> Agregar Usuario</button>

    <div class='form-group'>
      <label class='sr-only'>Límite</label>
      <select class='form-control' name='limit'>
        <?php
        foreach ($limites as $row) {
          echo '<option value="' . $row->nombre . '">' . $row->nombre . '</option>';
        }
        ?>
      </select>
    </div>
    <div class='form-group'>
      <label class='sr-only'>Buscar </label>
      <input type='search' class='form-control' name='buscar' placeholder='Buscar'>
    </div>
    <button type="submit" class="btn btn-default" id='btn_buscar' data-loading-text="Buscando..."><span class="glyphicon glyphicon-search"></span> Buscar</button>
  </form>

  <div class="table-responsive">
    <table class="table table-hover table-bordered" id="tabla_usuarios">
      <thead>
        <tr><th class="col-xs-2">Cedula</th><th class="col-xs-4">Nombre</th><th class="col-xs-2">Grupo</th>
          <th class="col-xs-2">Especialidad</th><th class="col-xs-2">Opciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($lista as $row) { ?>
          <tr <?php if ($row->status == 2) echo ' class="danger"' ?>>
            <td><?php echo $row->cedula; ?></td>
            <td><?php echo $row->nombre . ' ' . $row->apellido; ?></td>
            <td><?php echo $row->grupo_usuario_nombre; ?></td>
            <td><?php echo $row->especialidad_nombre; ?></td>
            <td>
              <button type="button" class="btn btn-xs" onclick="get(<?php echo $row->id; ?>);"><span class="glyphicon glyphicon-edit"></span></button>
              <button type="button" class="btn btn-xs" onclick="eliminar(<?php echo $row->id; ?>);"><span class="glyphicon glyphicon-minus-sign"></span></button>
              <button type="button" class="btn btn-xs" onclick="restaurar_clave(<?php echo $row->id; ?>);"><span class="glyphicon glyphicon-refresh"></span></button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <?= $paginacion; ?>
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="usuarioModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="width: 80% !important;">
    <div class="modal-content">
      <form role="form" id="form_usuario">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Usuario</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="form-group col-xs-4">
              <label for="cedula">Cedula</label>
              <input type="text" class="form-control positive-integer" name="cedula" placeholder="Cedula" required>
              <input type="hidden" name="id" value="">
            </div>
            <div class="form-group col-xs-4">
              <label for="nombre">Nombre</label>
              <input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
            </div>
            <div class="form-group col-xs-4">
              <label for="apellido">Apellido</label>
              <input type="text" class="form-control" name="apellido" placeholder="Apellido" required>
            </div>
            <div class="form-group col-xs-4">
              <label for="sexo">Sexo</label>
              <select class="form-control" name="sexo" required>
                <option value="">Sexos</option>
                <?php
                foreach ($sexos as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-xs-4">
              <label for="correo">Correo</label>
              <input type="email" class="form-control" name="correo" placeholder="Correo" required>
            </div>
            <div class="form-group col-xs-4">
              <label for="grupo_usuario">Grupo</label>
              <select class="form-control" name="grupo_usuario" required>
                <option value="">Grupos</option>
                <?php
                foreach ($grupos as $row) {
                  if ($usuario->grupo_usuario != 1 && $row->id == 1) {
                    continue;
                  }
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-xs-4">
              <label for="especialidad">Especialidad</label>
              <select class="form-control" name="especialidad">
                <option value="">No Aplica</option>
                <?php
                foreach ($especialidades as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-xs-4">
              <label for="turno">Turno</label>
              <select class="form-control" name="turno">
                <option value="">No Aplica</option>
                <?php
                foreach ($turnos as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-xs-4">
              <label for="status">Estatus</label>
              <select class="form-control" name="status" required>
                <option value="">Estatus</option>
                <?php
                foreach ($status as $row) {
                  echo '<option value="' . $row->id . '">' . $row->nombre . '</option>';
                }
                ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" data-loading-text="Guardando...">Guardar</button>
        </div>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script src="<?php echo base_url(); ?>media/jquery.numeric.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_usuarios.js"></script>
