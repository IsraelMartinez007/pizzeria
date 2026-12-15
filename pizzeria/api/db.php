<?php
// Conexión
session_start();
header('Content-Type: application/json; charset=utf-8');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=pizzeria;charset=utf8mb4',
            'root',   
            '',       
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return $pdo;
}

function responder($datos, int $codigo = 200): void {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function entrada(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}


function requerir_sesion(?string $rol = null): array {
    $u = $_SESSION['usuario'] ?? null;
    if (!$u) responder(['error' => 'Debes iniciar sesión'], 401);
    if ($rol && $u['rol'] !== $rol) responder(['error' => 'No tienes permiso'], 403);
    return $u;
}
