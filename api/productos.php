<?php
// Endpoint de productos (con sus opciones). Una sola dirección
require __DIR__ . '/db.php';

$metodo = $_SERVER['REQUEST_METHOD'];
requerir_sesion();

function validar(array $d): array {
    $cat = (int)($d['categoria_id'] ?? 0);
    $nombre = trim($d['nombre'] ?? '');
    $desc = trim($d['descripcion'] ?? '');
    $precio = $d['precio'] ?? null;
    $existencia = $d['existencia'] ?? 0;

    if ($nombre === '' || $cat <= 0) {
        responder(['error' => 'Escribe el nombre y elige una categoría'], 422);
    }
    if (!is_numeric($precio) || $precio < 0) {
        responder(['error' => 'El precio debe ser un número de 0 en adelante'], 422);
    }
    if (!is_numeric($existencia) || $existencia < 0) {
        responder(['error' => 'La existencia debe ser un número de 0 en adelante'], 422);
    }
    return [$cat, $nombre, $desc ?: null, round((float)$precio, 2), (int)$existencia];
}

if ($metodo === 'GET') {
    $filas = db()->query(
        'SELECT p.id, p.categoria_id, c.nombre AS categoria, p.nombre, p.descripcion, p.precio, p.existencia
         FROM productos p
         JOIN categorias c ON c.id = p.categoria_id
         WHERE p.activo = 1
         ORDER BY c.id, p.nombre'
    )->fetchAll();

    // Opciones de cada producto
    $opsPorGrupo = [];
    foreach (db()->query('SELECT id, grupo_id, nombre, precio_extra FROM opciones ORDER BY id')->fetchAll() as $o) {
        $opsPorGrupo[(int)$o['grupo_id']][] = [
            'id' => (int)$o['id'], 'nombre' => $o['nombre'], 'precio_extra' => (float)$o['precio_extra'],
        ];
    }
    $gruposPorProducto = [];
    foreach (db()->query('SELECT id, producto_id, nombre, tipo, obligatorio FROM opcion_grupos ORDER BY id')->fetchAll() as $g) {
        $gruposPorProducto[(int)$g['producto_id']][] = [
            'id' => (int)$g['id'], 'nombre' => $g['nombre'], 'tipo' => $g['tipo'],
            'obligatorio' => (bool)$g['obligatorio'], 'opciones' => $opsPorGrupo[(int)$g['id']] ?? [],
        ];
    }

    foreach ($filas as &$f) {
        $f['id'] = (int)$f['id'];
        $f['categoria_id'] = (int)$f['categoria_id'];
        $f['precio'] = (float)$f['precio'];
        $f['existencia'] = (int)$f['existencia'];
        $f['grupos'] = $gruposPorProducto[$f['id']] ?? [];
    }
    unset($f);
    $categorias = db()->query('SELECT id, nombre FROM categorias ORDER BY id')->fetchAll();
    responder(['productos' => $filas, 'categorias' => $categorias]);
}

requerir_sesion('admin');

if ($metodo === 'POST') {
    $v = validar(entrada());
    $st = db()->prepare('INSERT INTO productos (categoria_id, nombre, descripcion, precio, existencia) VALUES (?,?,?,?,?)');
    $st->execute($v);
    responder(['id' => (int)db()->lastInsertId()], 201);
}

if ($metodo === 'PUT') {
    $d = entrada();
    $id = (int)($d['id'] ?? 0);
    if ($id <= 0) responder(['error' => 'Falta el producto a editar'], 422);
    $v = validar($d);
    $st = db()->prepare('UPDATE productos SET categoria_id=?, nombre=?, descripcion=?, precio=?, existencia=? WHERE id=? AND activo=1');
    $st->execute([...$v, $id]);
    responder(['ok' => true]);
}

if ($metodo === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) responder(['error' => 'Falta el producto a eliminar'], 422);
    db()->prepare('UPDATE productos SET activo = 0 WHERE id = ?')->execute([$id]);
    responder(['ok' => true]);
}

responder(['error' => 'Método no permitido'], 405);
