<div class="row">
  <h4 style="margin-top: 0px;">Estatus de las Citas generadas.</h4>
  <div class="col-md-4" style="margin-top: 40px;">
    <table class="table table-condensed table-bordered">
      <tr class="active">
        <td>Status</td><td>Total</td>
      </tr>
      <?php
      $total = 0;
      foreach ($e->total_citas_por_status as $value) {
        $total += $value->total;
        echo "<tr><td>$value->status</td><td>$value->total</td></tr>";
      }
      echo "<tr class='active'><td>Total</td><td>$total</td></tr>";
      ?>
    </table>
  </div>
  <div class="col-md-6 col-md-offset-2" id="grafico_status" style="height: 300px;"></div>
</div>
<hr>
<div class="row">
  <h4 style="margin-top: 0px;">Motivos de las Consultas Atendidas.</h4>
  <div class="col-md-4" style="margin-top: 40px;">
    <table class="table table-condensed table-bordered">
      <tr class="active">
        <td>Motivo</td><td>Total</td>
      </tr>
      <?php
      $total = 0;
      foreach ($e->total_atendidos_por_motivos as $value) {
        $total += $value->total;
        echo "<tr><td>$value->motivo</td><td>$value->total</td></tr>";
      }
      echo "<tr class='active'><td>Total</td><td>$total</td></tr>";
      ?>
    </table>
  </div>
  <div class="col-md-6 col-md-offset-2" id="grafico_motivos" style="height: 300px;"></div>
</div>
<hr>
<div class="row">
    <h4 style="margin-top: 0px;">Consultas y Pacientes atendidos por Especialidad.</h4>
  <div class="col-md-4" style="margin-top: 40px;">
    <table class="table table-condensed table-bordered">
      <tr class="active">
        <td>Especialidad</td><td>Consultas</td><td>Pacientes</td>
      </tr>
      <?php
      $total_consultas = 0;
      $total_pacientes = 0;
      foreach ($e->total_atendidos_por_especialidad as $value) {
        $total_consultas += $value->consultas;
        $total_pacientes += $value->pacientes;
        echo "<tr><td>$value->nombre</td><td>$value->consultas</td><td>$value->pacientes</td></tr>";
      }
      echo "<tr class='active'><td>Total</td><td>$total_consultas</td><td>$total_pacientes</td></tr>";
      ?>
    </table>
  </div>
  <div class="col-md-8" id="grafico_especialidades" style="margin-top: 40px;"></div>
</div>
<hr>
<div class="row">
    <h4 style="margin-top: 0px;">Consultas y Pacientes atendidos por Parroquias.</h4>
  <div class="col-md-4" style="margin-top: 40px;">
    <table class="table table-condensed table-bordered">
      <tr class="active">
        <td>Parroquia</td><td>Consultas</td><td>Pacientes</td>
      </tr>
      <?php
      $total_consultas = 0;
      $total_pacientes = 0;
      foreach ($e->total_atendidos_por_parroquias as $value) {
        $total_consultas += $value->consultas;
        $total_pacientes += $value->pacientes;
        echo "<tr><td>$value->nombre</td><td>$value->consultas</td><td>$value->pacientes</td></tr>";
      }
      $otros = $e->total_atendidos_otros_municipios;
      $total_consultas += $otros->consultas;
      $total_pacientes += $otros->pacientes;
      echo "<tr><td>$otros->nombre</td><td>$otros->consultas</td><td>$otros->pacientes</td></tr>";

      $estados = $e->total_atendidos_otros_estados;
      $total_consultas += $estados->consultas;
      $total_pacientes += $estados->pacientes;
      echo "<tr><td>$estados->nombre</td><td>$estados->consultas</td><td>$estados->pacientes</td></tr>";

      echo "<tr class='active'><td>Total</td><td>$total_consultas</td><td>$total_pacientes</td></tr>";
      ?>
    </table>
  </div>
  <div class="col-md-8" id="grafico_parroquias" style="margin-top: 40px;"></div>
</div>