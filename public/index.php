<?php
// php-web: página mínima de nixos-produccion.
//   /health -> JSON de estado (lo usará el health checker)
//   /       -> página HTML simple
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($path === '/health') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['status' => 'ok', 'service' => 'php-web']);
    exit;
}

if ($path !== '/') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "404\n";
    exit;
}

header('Content-Type: text/html; charset=utf-8');
$host = htmlspecialchars(gethostname() ?: 'desconocido', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>nixos-produccion</title>
</head>
<body>
  <h1>nixos-produccion</h1>
  <p>Servido por PHP-FPM dentro del contenedor <code><?= $host ?></code>.</p>
  <p>La API de notas está en <code>/api/notes</code>.</p>
</body>
</html>
