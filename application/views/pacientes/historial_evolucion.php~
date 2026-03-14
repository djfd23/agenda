<div class="row-fluid">
  <div class="panel-group" id="accordion">
    <?php
    $i = 0;
    foreach ($historial_evolucion as $row) {
      $i++;
      echo '<div class="panel panel-default">'
      . '<div class="panel-heading"><h4 class="panel-title">'
      . '<a data-toggle="collapse" data-parent="#accordion" href="#collapse' . $i . '" style="color: #dd4814">'
      . $row->especialista_nombre . ' (' . $row->especialidad_nombre . ') <small>' . $row->fecha . ' (' . $row->motivo_nombre . ') ' . $row->status_nombre . '</small>'
      . '</a></h4></div><div id="collapse' . $i . '" class="panel-collapse collapse">'
      . '<div class="panel-body"><strong>Observaciones:</strong> ' . $row->observaciones . '<br><strong>Evolución:</strong> ' . $row->evolucion . '</div></div></div>';
    }
    ?>
  </div>
</div>