<?php
// Cuentas 
require __DIR__ . '/lib_ventas.php';

$usuario = requerir_sesion();
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    if (isset($_GET['id'])) {
        $v = venta_completa((int)$_GET['id']);
        if (!$v) responder(['error' => 'No existe esa cuenta'], 404);
        responder(['venta' => $v]);
    }
    $filas = db()->query(
        "SELECT v.id, v.tipo, v.etiqueta, v.cliente_nombre, v.total, v.creado_en,
                (SELECT COALESCE(SUM(d.cantidad), 0) FROM venta_detalle d WHERE d.venta_id = v.id) AS piezas
         FROM ventas v WHERE v.estado = 'abierta' ORDER BY v.creado_en DESC"
    )->fetchAll();
    foreach ($filas as &$f) {
        $f['id'] = (int)$f['id'];
        $f['total'] = (float)$f['total'];
        $f['piezas'] = (int)$f['piezas'];
    }
    unset($f);
    responder(['ventas' => $filas]);
}

if ($metodo === 'POST') {
    $tipo = entrada()['tipo'] ?? '';
    if (!in_array($tipo, ['local', 'domicilio'], true)) responder(['error' => 'Tipo de venta no válido'], 422);
    db()->prepare('INSERT INTO ventas (tipo, usuario_id) VALUES (?, ?)')->execute([$tipo, $usuario['id']]);
    responder(['venta' => venta_completa((int)db()->lastInsertId())], 201);
}

if ($metodo === 'PUT') {
    $d = entrada();
    $id = (int)($d['id'] ?? 0);
    venta_abierta($id);
    $envio = $d['costo_envio'] ?? 0;
    if ($envio === '' || $envio === null) $envio = 0;
    if (!is_numeric($envio) || $envio < 0) responder(['error' => 'El costo de envío debe ser 0 o más'], 422);

    db()->prepare(
        'UPDATE ventas SET etiqueta = ?, cliente_nombre = ?, cliente_telefono = ?, direccion = ?, costo_envio = ? WHERE id = ?'
    )->execute([
        texto_limpio($d, 'etiqueta', 60),
        texto_limpio($d, 'cliente_nombre', 80),
        texto_limpio($d, 'cliente_telefono', 30),
        texto_limpio($d, 'direccion', 250),
        round((float)$envio, 2),
        $id,
    ]);
    recalcular($id);
    responder(['venta' => venta_completa($id)]);
}

if ($metodo === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    venta_abierta($id);
    db()->prepare("UPDATE ventas SET estado = 'cancelada' WHERE id = ?")->execute([$id]);
    responder(['ok' => true]);
}

responder(['error' => 'Método no permitido'], 405);
