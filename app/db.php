<?php
function loadEnvFile($path) {
    $vars = [];

    if (!file_exists($path)) {
        return $vars;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $vars[trim($parts[0])] = trim($parts[1]);
        }
    }

    return $vars;
}

$config = loadEnvFile('/etc/myapp/app.env');

$host = $config['DB_HOST'] ?? '127.0.0.1';
$port = (int)($config['DB_PORT'] ?? '3306');
$db   = $config['DB_NAME'] ?? 'training_db';
$user = $config['DB_USER'] ?? 'appuser';
$pass = $config['DB_PASS'] ?? '';

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>