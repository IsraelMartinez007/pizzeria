<?php
// Funciones compartidas por ventas
require_once __DIR__ . '/db.php';

function normalizar_venta(array $v): array {
    $v['id'] = (int)$v['id'];
    $v['usuario_id'] = $v['usuario_id'] === null ? null : (int)$v['usuario_id'];
    foreach (['costo_envio', 'subtotal', 'total'] as $k) $v[$k] = (float)$v[$k];
    foreach (['pago_con', 'cambio'] as $k) $v[$k] = $v[$k] === null ? null : (float)$v[$k];
    return $v;
}

// Devuelve la cuenta 
function venta_completa(int $id): ?array {
    $st = db()->prepare(
        'SELECT v.*, u.nombre AS atendio FROM ventas v LEFT JOIN usuarios u ON u.id = v.usuario_id WHERE v.id = ?'
    );
    $st->execute([$id]);
    $v = $st->fetch();
    if (!$v) return null;
    $v = normalizar_venta($v);

    $it = db()->prepare(
        'SELECT id, producto_id, nombre, opciones, precio_unitario, cantidad, subtotal
         FROM venta_detalle WHERE venta_id = ? ORDER BY id'
    );
    $it->execute([$id]);
    $items = $it->fetchAll();
    foreach ($items as &$i) {
        $i['id'] = (int)$i['id'];
        $i['producto_id'] = (int)$i['producto_id'];
        $i['cantidad'] = (int)$i['cantidad'];
        $i['precio_unitario'] = (float)$i['precio_unitario'];
        $i['subtotal'] = (float)$i['subtotal'];
        $i['opciones'] = json_decode($i['opciones'] ?: '[]', true) ?: [];
    }
    unset($i);
    $v['items'] = $items;
    return $v;
}

// Vuelve a calcular subtotal y total de una cuenta
function recalcular(int $id): void {
    $st = db()->prepare('SELECT COALESCE(SUM(subtotal), 0) FROM venta_detalle WHERE venta_id = ?');
    $st->execute([$id]);
    $sub = round((float)$st->fetchColumn(), 2);

    $st = db()->prepare('SELECT tipo, costo_envio FROM ventas WHERE id = ?');
    $st->execute([$id]);
    $v = $st->fetch();
    $envio = ($v && $v['tipo'] === 'domicilio') ? (float)$v['costo_envio'] : 0.0;

    db()->prepare('UPDATE ventas SET subtotal = ?, total = ? WHERE id = ?')
        ->execute([$sub, round($sub + $envio, 2), $id]);
}

// Obtiene la cuenta y se asegura de que siga abierta
function venta_abierta(int $id): array {
    $st = db()->prepare('SELECT * FROM ventas WHERE id = ?');
    $st->execute([$id]);
    $v = $st->fetch();
    if (!$v) responder(['error' => 'No existe esa cuenta'], 404);
    if ($v['estado'] !== 'abierta') responder(['error' => 'Esta cuenta ya fue cobrada o cancelada'], 409);
    return $v;
}

function texto_limpio(array $d, string $campo, int $max): ?string {
    $t = trim((string)($d[$campo] ?? ''));
    return $t === '' ? null : mb_substr($t, 0, $max);
}
