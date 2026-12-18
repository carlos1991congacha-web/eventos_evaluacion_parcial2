<?php
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $name = getenv('DB_NAME') ?: 'eventos_db';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    try {
        $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (Throwable $e) {
        $dir = __DIR__ . '/storage';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $pdo = new PDO('sqlite:' . $dir . '/eventos.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $pdo->exec("CREATE TABLE IF NOT EXISTS eventos (evento_id INTEGER PRIMARY KEY AUTOINCREMENT, nombre TEXT NOT NULL, descripcion TEXT, fecha TEXT NOT NULL, ubicacion TEXT NOT NULL, creado_en TEXT DEFAULT CURRENT_TIMESTAMP);");
        $pdo->exec("CREATE TABLE IF NOT EXISTS clientes (cliente_id INTEGER PRIMARY KEY AUTOINCREMENT, nombre TEXT NOT NULL, apellido TEXT NOT NULL, email TEXT NOT NULL UNIQUE, telefono TEXT, creado_en TEXT DEFAULT CURRENT_TIMESTAMP);");
        $pdo->exec("CREATE TABLE IF NOT EXISTS reservaciones (reservacion_id INTEGER PRIMARY KEY AUTOINCREMENT, evento_id INTEGER NOT NULL, cliente_id INTEGER NOT NULL, fecha_reserva TEXT DEFAULT CURRENT_TIMESTAMP, UNIQUE(evento_id, cliente_id), FOREIGN KEY(evento_id) REFERENCES eventos(evento_id) ON DELETE CASCADE, FOREIGN KEY(cliente_id) REFERENCES clientes(cliente_id) ON DELETE CASCADE);");
    }
    return $pdo;
}

function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = [$type, $message]; }
