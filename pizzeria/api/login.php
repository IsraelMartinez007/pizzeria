<?php
require __DIR__ . '/db.php';

$d = entrada();
$correo = trim($d['correo'] ?? '');
$password = $d['password'] ?? '';

if ($correo === '' || $password === '') {
    responder(['error' => 'Escribe tu correo y contraseña'], 422);
}

$st = db()->prepare('SELECT id, nombre, correo, password_hash, rol FROM usuarios WHERE correo = ? AND activo = 1');
$st->execute([$correo]);
$u = $st->fetch();

if (!$u || !password_verify($password, $u['password_hash'])) {
    responder(['error' => 'Correo o contraseña incorrectos'], 401);
}

session_regenerate_id(true);
unset($u['password_hash']);
$_SESSION['usuario'] = $u;
responder(['usuario' => $u]);
