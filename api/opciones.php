<?php
//opciones (grupos y opciones) de un producto. 
require __DIR__ . '/db.php';
requerir_sesion('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') responder(['error' => 'Método no permitido'], 405);

$d = entrada();
$productoId = (int)($d['producto_id'] ?? 0);
$grupos = $d['grupos'] ?? [];
if ($productoId <= 0 || !is_array($grupos)) responder(['error' => 'Datos incompletos'], 422);

// Valida 
foreach ($grupos as $g) {
    if (trim($g['nombre'] ?? '') === '') responder(['error' => 'Cada grupo necesita un nombre'], 422);
    if (!in_array($g['tipo'] ?? '', ['unica', 'multiple'], true)) responder(['error' => 'Tipo de grupo no válido'], 422);
    $ops = $g['opciones'] ?? [];
    if (!is_array($ops) || count($ops) === 0) responder(['error' => "El grupo «{$g['nombre']}» necesita al menos una opción"], 422);
    foreach ($ops as $o) {
        if (trim($o['nombre'] ?? '') === '') responder(['error' => "Hay una opción sin nombre en «{$g['nombre']}»"], 422);
        if (!is_numeric($o['precio_extra'] ?? 0) || $o['precio_extra'] < 0) {
            responder(['error' => 'El precio extra debe ser 0 o más'], 422);
        }
    }
}

$pdo = db();
$pdo->beginTransaction();
try {
    $pdo->prepare('DELETE FROM opcion_grupos WHERE producto_id = ?')->execute([$productoId]); // borra también sus opciones
    $insG = $pdo->prepare('INSERT INTO opcion_grupos (producto_id, nombre, tipo, obligatorio) VALUES (?,?,?,?)');
    $insO = $pdo->prepare('INSERT INTO opciones (grupo_id, nombre, precio_extra) VALUES (?,?,?)');
    foreach ($grupos as $g) {
        $insG->execute([$productoId, mb_substr(trim($g['nombre']), 0, 40), $g['tipo'], empty($g['obligatorio']) ? 0 : 1]);
        $gid = (int)$pdo->lastInsertId();
        foreach ($g['opciones'] as $o) {
            $insO->execute([$gid, mb_substr(trim($o['nombre']), 0, 60), round((float)($o['precio_extra'] ?? 0), 2)]);
        }
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    responder(['error' => 'No se pudieron guardar las opciones'], 500);
}
responder(['ok' => true]);
