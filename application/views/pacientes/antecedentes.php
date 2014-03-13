
<form role="form" id="form_antecedentes" class="disabled">
  <fieldset>
    <!--<div class="row">-->
    <legend>Antecedentes Perinatales</legend>
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <strong>Gestación</strong>
        <div class="checkbox">
          <label><input type="checkbox" name="gestacion[]" value="1" <?php if($gestacion[3]==1) echo 'checked'; ?>> Deseado</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="gestacion[]" value="2" <?php if($gestacion[2]==1) echo 'checked'; ?>> Controlado</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="gestacion[]" value="4"<?php if($gestacion[1]==1) echo 'checked'; ?>> Normal</label>
          <input type="hidden" name="gestacion[]" value="8">
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="status">Tipo de Parto</label>
        <select class="form-control" name="status" required>
          <option value="I">Institucional</option>
          <option value="D">Domiciliado</option>
        </select>
      </div>
      <div class="form-group col-md-6">
        <label for="patologicas">Patologicas</label>
        <input type="text" class="form-control" name="patologicas" value="">
      </div>
      <div class="form-group col-md-9">
        <label for="medicamentos">Medicamentos Recibidos</label>
        <input type="text" class="form-control" name="medicamentos" value="">
      </div>
    </div>

    <legend>Antecedentes de Aborto</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="1" <?php if($aborto[7]==1) echo 'checked'; ?>> Antecedentes de Aborto</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="2" <?php if($aborto[6]==1) echo 'checked'; ?>> Forceps</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="4" <?php if($aborto[5]==1) echo 'checked'; ?>> Cesarea</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="8" <?php if($aborto[4]==1) echo 'checked'; ?>> RNT</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="16" <?php if($aborto[3]==1) echo 'checked'; ?>> RNPT</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="32" <?php if($aborto[2]==1) echo 'checked'; ?>> Itricia</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="64" <?php if($aborto[1]==1) echo 'checked'; ?>> Cianosis</label>
          <input type="hidden" name="aborto[]" value="128">
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="causa">Causa de aborto</label>
        <input type="text" class="form-control" name="causa" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="motivo">Motivo de cesarea</label>
        <input type="text" class="form-control" name="motivo" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="gestacion">Semanas de gestación</label>
        <input type="text" class="form-control" name="gestacion" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="patologia">Patología</label>
        <input type="text" class="form-control" name="patologia" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="tratamiento">Tratamiento</label>
        <input type="text" class="form-control" name="tratamiento" value="">
      </div>
    </div>

    <legend>Antecedentes Familiares</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="1"> Madre Sana</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="2"> Padre Sano</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="4"> Conviven juntos</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="8"> Planificación Familiar</label>
        </div>
      </div>
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="16"> Ingestión de Alcohol</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="32"> Drogas</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="64"> Consanguinidad</label>
          <input type="hidden" name="familiares[]" value="128">
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="consideraciones">Patología de la madre</label>
        <input type="text" class="form-control" name="madre_patologia" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="consideraciones">Patología del padre</label>
        <input type="text" class="form-control" name="madre_patologia" value="">
      </div>
      <div class="form-group col-md-6">
        <label for="consideraciones">Consideraciones</label>
        <input type="text" class="form-control" name="consideraciones" value="">
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-save"></span> Guardar Antecedentes</button>
      </div>
    </div>
  </fieldset>
</form>

