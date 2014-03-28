<!-- Modal -->
<div class="modal fade" id="generalModal" tabindex="-1" role="dialog" aria-labelledby="generalModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form role="form" id="formGeneral">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel"><?= $titulo_singular; ?></h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="id">Id</label>
            <input type="hidden" name="tabla" value="<?= $tb ?>">
            <input type="text" class="form-control" name="id" placeholder="id" disabled="disabled">
            <input type="hidden" name="id">
          </div>
          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" name="_guardar" data-loading-text="Guardando...">Guardar</button>
        </div>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->