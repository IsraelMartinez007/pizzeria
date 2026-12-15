<?php
// Corte de caja de un día. Lo pueden consultar administrador y cajero.
require __DIR__ . '/lib_reportes.php';
requerir_sesion();

$fecha = $_GET['fecha'] ?? date('Y-m-d');
[$desde, $hasta, $dia] = rango('dia', $fecha);

$datos = datos_periodo($desde, $hasta);
$datos['fecha'] = $dia;


$datos['abiertas'] = (int)db()->query("SELECT COUNT(*) FROM ventas WHERE estado = 'abierta'")->fetchColumn();

$st = db()->prepare("SELECT COUNT(*) FROM ventas WHERE estado = 'cancelada' AND creado_en >= ? AND creado_en < ?");
$st->execute([$desde, $hasta]);
$datos['canceladas'] = (int)$st->fetchColumn();

responder($datos);
