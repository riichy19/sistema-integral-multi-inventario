<?php
// Carga de variables de entorno desde .env (sin dependencias externas)
function loadEnvIfPresent(string $path): void {
    if (!is_file($path) || !is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || $line[0] === ';') {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $val = trim($parts[1]);
        if ((strlen($val) >= 2) && (($val[0] === '"' && substr($val, -1) === '"') || ($val[0] === "'" && substr($val, -1) === "'"))) {
            $val = substr($val, 1, -1);
        }
        putenv($key . '=' . $val);
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
    }
}

// Intentar cargar .env desde la raíz del proyecto
$projectRootEnv = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
loadEnvIfPresent($projectRootEnv);

// Obtener configuración de entorno (valores por defecto seguros)
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') ?: 'uniparts';
$dbPort = getenv('DB_PORT') ? (int) getenv('DB_PORT') : 3306;
$dbCharset = getenv('DB_CHARSET') ?: 'utf8mb4';
$dbDebug = strtolower((string) getenv('APP_DEBUG')) === 'true';

// Crear conexión
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

// Verificar la conexión (mensaje genérico para no filtrar detalles)
if ($conn->connect_error) {
    http_response_code(500);
    $msg = 'Error de conexión a la base de datos. Verifica las variables de entorno.';
    if ($dbDebug) {
        $msg .= ' Detalle: ' . $conn->connect_error . ' (host=' . $dbHost . ', user=' . $dbUser . ', db=' . $dbName . ', port=' . $dbPort . ')';
    }
    error_log('[DB_CONNECT_ERROR] ' . $conn->connect_error);
    die($msg);
}

// Establecer el charset
if (method_exists($conn, 'set_charset')) {
    @$conn->set_charset($dbCharset);
}
?>
