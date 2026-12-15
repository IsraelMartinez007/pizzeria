<?php

require __DIR__ . '/lib_ventas.php';
requerir_sesion();
$metodo = $_SERVER['REQUEST_METHOD'];

function validar_cantidad($c): int {
    $c = (int)$c;
    if ($c < 1 || $c > 99) responder(['error' => 'La cantidad debe ser de 1 a 99'], 422);
    return $c;
}

if ($metodo === 'POST') {
    $d = entrada();
    $ventaId = (int)($d['venta_id'] ?? 0);
    venta_abierta($ventaId);
    $cant = validar_cantidad($d['cantidad'] ?? 1);

    $st = db()->prepare('SELECT id, nombre, precio, existencia FROM productos WHERE id = ? AND activo = 1');
    $st->execute([(int)($d['producto_id'] ?? 0)]);
    $p = $st->fetch();
    if (!$p) responder(['error' => 'Ese producto ya no está disponible'], 404);

    // Validar las opciones elegidas
    $st = db()->prepare('SELECT id, nombre, tipo, obligatorio FROM opcion_grupos WHERE producto_id = ? ORDER BY id');
    $st->execute([$p['id']]);
    $grupos = $st->fetchAll();

    $ids = array_values(array_unique(array_map('intval', is_array($d['opciones'] ?? null) ? $d['opciones'] : [])));
    $elegidas = [];
    if ($ids) {
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $st = db()->prepare(
            "SELECT o.id, o.grupo_id, o.nombre, o.precio_extra, g.nombre AS grupo
             FROM opciones o JOIN opcion_grupos g ON g.id = o.grupo_id
             WHERE g.producto_id = ? AND o.id IN ($marcas) ORDER BY o.id"
        );
        $st->execute([$p['id'], ...$ids]);
        $elegidas = $st->fetchAll();
        if (count($elegidas) !== count($ids)) responder(['error' => 'Una de las opciones ya no es válida'], 422);
    }
    foreach ($grupos as $g) {
        $n = count(array_filter($elegidas, fn($e) => (int)$e['grupo_id'] === (int)$g['id']));
        if ($g['obligatorio'] && $n === 0) responder(['error' => "Elige una opción de {$g['nombre']}"], 422);
        if ($g['tipo'] === 'unica' && $n > 1) responder(['error' => "En {$g['nombre']} solo puedes elegir una"], 422);
    }

    $extra = 0.0;
    $foto = [];
    foreach ($elegidas as $e) {
        $extra += (float)$e['precio_extra'];
        $foto[] = ['grupo' => $e['grupo'], 'nombre' => $e['nombre'], 'precio' => (float)$e['precio_extra']];
    }
    $precio = round((float)$p['precio'] + $extra, 2);
    $json = json_encode($foto, JSON_UNESCAPED_UNICODE);

    // lo que ya hay en la cuenta + lo nuevo no puede pasar de lo que hay
    $st = db()->prepare('SELECT COALESCE(SUM(cantidad), 0) FROM venta_detalle WHERE venta_id = ? AND producto_id = ?');
    $st->execute([$ventaId, $p['id']]);
    if ((int)$st->fetchColumn() + $cant > (int)$p['existencia']) {
        responder(['error' => "Solo quedan {$p['existencia']} de {$p['nombre']}"], 409);
    }

    // Si ya existe el producto, se suma la cantidad
    $st = db()->prepare('SELECT id, cantidad, precio_unitario FROM venta_detalle WHERE venta_id = ? AND producto_id = ? AND opciones = ?');
    $st->execute([$ventaId, $p['id'], $json]);
    $ya = $st->fetch();
    if ($ya) {
        $nueva = (int)$ya['cantidad'] + $cant;
        db()->prepare('UPDATE venta_detalle SET cantidad = ?, subtotal = ? WHERE id = ?')
            ->execute([$nueva, round((float)$ya['precio_unitario'] * $nueva, 2), $ya['id']]);
    } else {
        db()->prepare(
            'INSERT INTO venta_detalle (venta_id, producto_id, nombre, opciones, precio_unitario, cantidad, subtotal)
             VALUES (?,?,?,?,?,?,?)'
        )->execute([$ventaId, $p['id'], $p['nombre'], $json, $precio, $cant, round($precio * $cant, 2)]);
    }
    recalcular($ventaId);
    responder(['venta' => venta_completa($ventaId)], 201);
}

if ($metodo === 'PUT') {
    $d = entrada();
    $st = db()->prepare('SELECT * FROM venta_detalle WHERE id = ?');
    $st->execute([(int)($d['id'] ?? 0)]);
    $r = $st->fetch();
    if (!$r) responder(['error' => 'No existe ese renglón'], 404);
    venta_abierta((int)$r['venta_id']);
    $cant = validar_cantidad($d['cantidad'] ?? 0);

    $st = db()->prepare('SELECT existencia, nombre FROM productos WHERE id = ?');
    $st->execute([$r['producto_id']]);
    $p = $st->fetch();
    $st = db()->prepare('SELECT COALESCE(SUM(cantidad), 0) FROM venta_detalle WHERE venta_id = ? AND producto_id = ? AND id <> ?');
    $st->execute([$r['venta_id'], $r['producto_id'], $r['id']]);
    if ((int)$st->fetchColumn() + $cant > (int)$p['existencia']) {
        responder(['error' => "Solo quedan {$p['existencia']} de {$p['nombre']}"], 409);
    }

    db()->prepare('UPDATE venta_detalle SET cantidad = ?, subtotal = ? WHERE id = ?')
        ->execute([$cant, round((float)$r['precio_unitario'] * $cant, 2), $r['id']]);
    recalcular((int)$r['venta_id']);
    responder(['venta' => venta_completa((int)$r['venta_id'])]);
}

if ($metodo === 'DELETE') {
    $st = db()->prepare('SELECT venta_id FROM venta_detalle WHERE id = ?');
    $st->execute([(int)($_GET['id'] ?? 0)]);
    $ventaId = (int)$st->fetchColumn();
    if ($ventaId <= 0) responder(['error' => 'No existe ese renglón'], 404);
    venta_abierta($ventaId);
    db()->prepare('DELETE FROM venta_detalle WHERE id = ?')->execute([(int)$_GET['id']]);
    recalcular($ventaId);
    responder(['venta' => venta_completa($ventaId)]);
}

responder(['error' => 'Método no permitido'], 405);
