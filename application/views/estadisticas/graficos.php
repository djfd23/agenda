<script type="text/javascript">
  $(function() {

    $('#grafico_status').highcharts({
      chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false
      },
      title: {
        text: ''
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
      },
      plotOptions: {
        pie: {
          allowPointSelect: true,
          cursor: 'pointer',
          dataLabels: {
            enabled: true,
            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
            style: {
              color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
            }
          }
        }
      },
      series: [{
          type: 'pie',
          name: 'Citas',
          data: [<?php
$j = 0;
foreach ($e->total_citas_por_status as $value) {
  if ($value->total == 0)
    continue;
  echo $j++ !== 0 ? ',' : '';
  echo "['$value->status', $value->total]";
}
?>]
        }]
    });


    $('#grafico_motivos').highcharts({
      chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false
      },
      title: {
        text: ''
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
      },
      plotOptions: {
        pie: {
          allowPointSelect: true,
          cursor: 'pointer',
          dataLabels: {
            enabled: true,
            format: '<b>{point.name}</b>: {point.percentage:.1f} %',
            style: {
              color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
            }
          }
        }
      },
      series: [{
          type: 'pie',
          name: 'Motivo',
          data: [<?php
$j = 0;
foreach ($e->total_atendidos_por_motivos as $value) {
  if ($value->total == 0)
    continue;
  echo $j++ !== 0 ? ',' : '';
  echo "['$value->motivo', $value->total]";
}
?>]
        }]
    });

$('#grafico_especialidades').highcharts({
            chart: {
                type: 'column'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: [<?php
$j = 0;
foreach ($e->total_atendidos_por_especialidad as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo "'$value->nombre'";
}
?>]
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Total'
                }
            },
            tooltip: {
                headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                    '<td style="padding:0"><b>{point.y}</b></td></tr>',
                footerFormat: '</table>',
                shared: true,
                useHTML: true
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [{
                name: 'Citas',
                data: [<?php
$j = 0;
foreach ($e->total_atendidos_por_especialidad as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo $value->consultas;
}
?>]
            }, {
                name: 'Pacientes',
                data: [<?php
$j = 0;
foreach ($e->total_atendidos_por_especialidad as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo $value->pacientes;
}
?>]
            }]
        });

$('#grafico_parroquias').highcharts({
            chart: {
                type: 'column'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: [<?php
$j = 0;
foreach ($e->total_atendidos_por_parroquias as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo "'$value->nombre'";
}
$municipios = $e->total_atendidos_otros_municipios;
$estados = $e->total_atendidos_otros_estados;
echo ",'$municipios->nombre'";
echo ",'$estados->nombre'";
?>]
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Total'
                }
            },
            tooltip: {
                headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                    '<td style="padding:0"><b>{point.y}</b></td></tr>',
                footerFormat: '</table>',
                shared: true,
                useHTML: true
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [{
                name: 'Citas',
                data: [<?php
$j = 0;
foreach ($e->total_atendidos_por_parroquias as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo $value->consultas;
}
echo ",$municipios->consultas";
echo ",$estados->consultas";
?>]
            }, {
                name: 'Pacientes',
                data: [<?php
$j = 0;
foreach ($e->total_atendidos_por_parroquias as $value) {
  echo $j++ !== 0 ? ',' : '';
  echo $value->pacientes;
}
echo ",$municipios->pacientes";
echo ",$estados->pacientes";
?>]
            }]
        });
  });

</script>

