<?php
// Practica: Hola Mundo web conectado a MySQL con Docker Compose
// La app lee los datos de conexion desde variables de entorno definidas en docker-compose.yml

$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'usuario';
$pass = getenv('DB_PASSWORD') ?: 'usuario123';
$name = getenv('DB_NAME') ?: 'holamundo_db';

$estado = '';
$detalle = '';
$visitas = null;

mysqli_report(MYSQLI_REPORT_OFF);
$conexion = @new mysqli($host, $user, $pass, $name);

if ($conexion->connect_errno) {
    $estado = 'ERROR';
    $detalle = 'No se pudo conectar a MySQL: ' . $conexion->connect_error;
} else {
    $estado = 'CONECTADO';
    $version = $conexion->server_info;

    // Tabla simple para demostrar lectura/escritura en la BD
    $conexion->query("CREATE TABLE IF NOT EXISTS visitas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fecha DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $conexion->query("INSERT INTO visitas () VALUES ()");
    $resultado = $conexion->query("SELECT COUNT(*) AS total FROM visitas");
    $visitas = $resultado ? (int) $resultado->fetch_assoc()['total'] : null;

    $detalle = "Servidor MySQL $version en el host '$host', base de datos '$name'.";
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola Mundo + MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; display: flex;
               justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .tarjeta { background: #fff; padding: 2.5rem 3rem; border-radius: 12px;
                   box-shadow: 0 4px 14px rgba(0,0,0,.12); text-align: center; max-width: 540px; }
        h1 { color: #2c3e50; margin-top: 0; }
        .ok { color: #1e8e3e; font-weight: bold; }
        .error { color: #d93025; font-weight: bold; }
        p { color: #444; }
    </style>
</head>
<body>
    <div class="tarjeta">
        <h1>&iexcl;Hola Mundo! &#127760;</h1>
        <p>Aplicaci&oacute;n web PHP ejecut&aacute;ndose con Docker Compose.</p>
        <p>Estado de la base de datos:
            <span class="<?= $estado === 'CONECTADO' ? 'ok' : 'error' ?>"><?= $estado ?></span>
        </p>
        <p><?= htmlspecialchars($detalle) ?></p>
        <?php if ($visitas !== null): ?>
            <p>Esta p&aacute;gina se ha visitado <strong><?= $visitas ?></strong> veces
               (contador guardado en MySQL).</p>
        <?php endif; ?>
    </div>
</body>
</html>
