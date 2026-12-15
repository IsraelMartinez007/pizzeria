<?php
// Consultas compartidas por reportes
require_once __DIR__ . '/db.php';
date_default_timezone_set('America/Merida');

// Convierte (periodo, fecha) en un rango de fechas: dia, semana (lunes a domingo) o mes
function rango(string $periodo, string $fecha): array {
    $d = DateTime::createFromFormat('Y-m-d', $fecha) ?: new DateTime();
    $d->setTime(0, 0);
    if ($periodo === 'semana') {
        $d->modify('-' . ((int)$d->format('N') - 1) . ' days');  
        $h = (clone $d)->modify('+7 days');
    } elseif ($periodo === 'mes') {
        $d->modify('first day of this month');
        $h = (clone $d)->modify('+1 month');
    } else {
        $h = (clone $d)->modify('+1 day');
    }
    
    return [
        $d->format('Y-m-d H:i:s'), $h->format('Y-m-d H:i:s'),
        $d->format('Y-m-d'), (clone $h)->modify('-1 day')->format('Y-m-d'),
    ];
}

function consultar(string $sql, string $desde, string $hasta): array {
    $st = db()->prepare($sql);
    $st->execute([$desde, $hasta]);
    return $st->fetchAll();
}


function datos_periodo(string $desde, string $hasta): array {
    $donde = "estado = 'pagada' AND pagado_en >= ? AND pagado_en < ?";

    $r = consultar(
        "SELECT COUNT(*) AS n, COALESCE(SUM(total), 0) AS total,
                COALESCE(SUM(CASE WHEN tipo = 'domicilio' THEN costo_envio ELSE 0 END), 0) AS envios
         FROM ventas WHERE $donde", $desde, $hasta
    )[0];

    $agrupar = function (string $campo) use ($donde, $desde, $hasta) {
        $filas = consultar(
            "SELECT $campo AS clave, COUNT(*) AS n, COALESCE(SUM(total), 0) AS total
             FROM ventas WHERE $donde GROUP BY $campo ORDER BY total DESC", $desde, $hasta
        );
        return array_map(fn($f) => ['clave' => $f['clave'], 'n' => (int)$f['n'], 'total' => (float)$f['total']], $filas);
    };

    $productos = consultar(
        "SELECT d.nombre, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total
         FROM venta_detalle d JOIN ventas v ON v.id = d.venta_id
         WHERE v.estado = 'pagada' AND v.pagado_en >= ? AND v.pagado_en < ?
         GROUP BY d.producto_id, d.nombre ORDER BY cantidad DESC, d.nombre", $desde, $hasta
    );
    $ventas = consultar(
        "SELECT id, pagado_en, tipo, etiqueta, cliente_nombre, metodo_pago, total
         FROM ventas WHERE $donde ORDER BY pagado_en", $desde, $hasta
    );

    return [
        'resumen' => ['n' => (int)$r['n'], 'total' => (float)$r['total'], 'envios' => (float)$r['envios']],
        'por_metodo' => $agrupar('metodo_pago'),
        'por_tipo' => $agrupar('tipo'),
        'productos' => array_map(fn($p) => ['nombre' => $p['nombre'], 'cantidad' => (int)$p['cantidad'], 'total' => (float)$p['total']], $productos),
        'ventas' => array_map(fn($v) => [
            'id' => (int)$v['id'], 'pagado_en' => $v['pagado_en'], 'tipo' => $v['tipo'],
            'detalle' => $v['tipo'] === 'domicilio' ? ($v['cliente_nombre'] ?? '') : ($v['etiqueta'] ?? ''),
            'metodo' => $v['metodo_pago'], 'total' => (float)$v['total'],
        ], $ventas),
    ];
}

// Ventas agrupadas para la gráfica
function serie(string $periodo, string $desde, string $hasta): array {
    $donde = "estado = 'pagada' AND pagado_en >= ? AND pagado_en < ?";
    $salida = [];

    if ($periodo === 'dia') {
        $mapa = [];
        foreach (consultar("SELECT HOUR(pagado_en) AS k, COUNT(*) AS n, COALESCE(SUM(total), 0) AS total FROM ventas WHERE $donde GROUP BY k", $desde, $hasta) as $f) {
            $mapa[(int)$f['k']] = $f;
        }
        $min = 8; $max = 22;
        foreach (array_keys($mapa) as $h) { $min = min($min, $h); $max = max($max, $h); }
        for ($h = $min; $h <= $max; $h++) {
            $salida[] = ['etiqueta' => sprintf('%02d h', $h), 'n' => (int)($mapa[$h]['n'] ?? 0), 'total' => (float)($mapa[$h]['total'] ?? 0)];
        }
        return $salida;
    }

    $mapa = [];
    foreach (consultar("SELECT DATE(pagado_en) AS k, COUNT(*) AS n, COALESCE(SUM(total), 0) AS total FROM ventas WHERE $donde GROUP BY k", $desde, $hasta) as $f) {
        $mapa[$f['k']] = $f;
    }
    foreach (new DatePeriod(new DateTime($desde), new DateInterval('P1D'), new DateTime($hasta)) as $dia) {
        $k = $dia->format('Y-m-d');
        $salida[] = ['etiqueta' => $k, 'n' => (int)($mapa[$k]['n'] ?? 0), 'total' => (float)($mapa[$k]['total'] ?? 0)];
    }
    return $salida;
}
