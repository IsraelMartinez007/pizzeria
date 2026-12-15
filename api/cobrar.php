<?php
// Cobra una cuenta
require __DIR__ . '/lib_ventas.php';
requerir_sesion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(['error' => 'Método no permitido'], 405);

$d = entrada();
$id = (int)($d['id'] ?? 0);
$metodoPago = $d['metodo'] ?? '';
$pdo = db();

function fallar(PDO $pdo, string $mensaje, int $codigo): void {
    if ($pdo->inTransaction()) $pdo->rollBack();
    responder(['error' => $mensaje], $codigo);
}

if (!in_array($metodoPago, ['efectivo', 'tarjeta', 'transferencia'], true)) {
    responder(['error' => 'Elige la forma de pago'], 422);
}

$pdo->beginTransaction();
try {
    $st = $pdo->prepare('SELECT * FROM ventas WHERE id = ? FOR UPDATE');
    $st->execute([$id]);
    $v = $st->fetch();
    if (!$v) fallar($pdo, 'No existe esa cuenta', 404);
    if ($v['estado'] !== 'abierta') fallar($pdo, 'Esta cuenta ya fue cobrada o cancelada', 409);

    recalcular($id);
    $st = $pdo->prepare('SELECT * FROM ventas WHERE id = ?');
    $st->execute([$id]);
    $v = $st->fetch();
    $total = (float)$v['total'];

    $st = $pdo->prepare('SELECT producto_id, SUM(cantidad) AS cant FROM venta_detalle WHERE venta_id = ? GROUP BY producto_id');
    $st->execute([$id]);
    $porProducto = $st->fetchAll();
    if (!$porProducto) fallar($pdo, 'La cuenta está vacía', 422);

    if ($v['tipo'] === 'domicilio' && trim((string)$v['direccion']) === '') {
        fallar($pdo, 'Falta la dirección de entrega', 422);
    }

    // Revisar y descontar existencias
    $sel = $pdo->prepare('SELECT nombre, existencia FROM productos WHERE id = ? FOR UPDATE');
    $upd = $pdo->prepare('UPDATE productos SET existencia = existencia - ? WHERE id = ?');
    foreach ($porProducto as $pp) {
        $sel->execute([$pp['producto_id']]);
        $p = $sel->fetch();
        if (!$p || (int)$p['existencia'] < (int)$pp['cant']) {
            $quedan = $p ? (int)$p['existencia'] : 0;
            fallar($pdo, 'No alcanza la existencia de ' . ($p['nombre'] ?? 'un producto') . " (quedan $quedan)", 409);
        }
        $upd->execute([(int)$pp['cant'], $pp['producto_id']]);
    }

    // Pago
    if ($metodoPago === 'efectivo') {
        $recibido = $d['pago_con'] ?? null;
        if (!is_numeric($recibido) || round((float)$recibido, 2) < $total) {
            fallar($pdo, 'El efectivo recibido no cubre el total', 422);
        }
        $recibido = round((float)$recibido, 2);
        $cambio = round($recibido - $total, 2);
    } else {
        $recibido = $total;
        $cambio = 0.0;
    }

    $pdo->prepare("UPDATE ventas SET estado = 'pagada', metodo_pago = ?, pago_con = ?, cambio = ?, pagado_en = NOW() WHERE id = ?")
        ->execute([$metodoPago, $recibido, $cambio, $id]);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    responder(['error' => 'No se pudo cobrar. Intenta de nuevo'], 500);
}

// Existencias actuales de los productos vendidos (RF-09)
$ids = array_map(fn($r) => (int)$r['producto_id'], $porProducto);
$marcas = implode(',', array_fill(0, count($ids), '?'));
$st = $pdo->prepare("SELECT id, nombre, existencia FROM productos WHERE id IN ($marcas) ORDER BY nombre");
$st->execute($ids);
$existencias = $st->fetchAll();
foreach ($existencias as &$e) { $e['id'] = (int)$e['id']; $e['existencia'] = (int)$e['existencia']; }
unset($e);

responder(['venta' => venta_completa($id), 'existencias' => $existencias]);
