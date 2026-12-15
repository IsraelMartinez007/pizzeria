<?php

require __DIR__ . '/db.php';

$usuarios = [
    ['Administrador', 'admin@pizzeria.com',  'admin123',  'admin'],
    ['Cajero',        'cajero@pizzeria.com', 'cajero123', 'usuario'],
];
$st = db()->prepare('INSERT IGNORE INTO usuarios (nombre, correo, password_hash, rol) VALUES (?,?,?,?)');
foreach ($usuarios as [$n, $c, $p, $r]) {
    $st->execute([$n, $c, password_hash($p, PASSWORD_DEFAULT), $r]);
}
responder(['ok' => 'Usuarios creados. Ahora borra api/setup.php']);
