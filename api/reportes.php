<?php
// Reporte de ventas por día, semana o mes.

require __DIR__ . '/lib_reportes.php';
requerir_sesion('admin');

$periodo = $_GET['periodo'] ?? 'dia';
if (!in_array($periodo, ['dia', 'semana', 'mes'], true)) $periodo = 'dia';
$fecha = $_GET['fecha'] ?? date('Y-m-d');

[$desde, $hasta, $primero, $ultimo] = rango($periodo, $fecha);

$datos = datos_periodo($desde, $hasta);
$datos['serie'] = serie($periodo, $desde, $hasta);
$datos['periodo'] = $periodo;
$datos['desde'] = $primero;
$datos['hasta'] = $ultimo;
responder($datos);
