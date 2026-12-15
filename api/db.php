<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'pizzeria';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        // Activa TLS cuando se conecta a TiDB Cloud (puerto 4000 o host de TiDB)
        if ($port === '4000' || strpos($host, 'tidbcloud.com') !== false) {
            if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }
            if (file_exists('/etc/ssl/certs/ca-certificates.crt')) {
                $opciones[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
            }
        }

        $pdo = new PDO($dsn, $user, $pass, $opciones);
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