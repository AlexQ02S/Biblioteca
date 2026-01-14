<?php
// debug_pass.php - PRUEBA RÁPIDA de verificación de contraseña
require_once __DIR__ . '/app/Models/Database.php'; // ajusta la ruta si hace falta

$cedula = '1234567891';
$clear = 'admin123'; // la contraseña que estás probando

try {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("SELECT id, cedula, contrasena, estado, deleted_at FROM usuarios WHERE cedula = :c LIMIT 1");
    $stmt->bindParam(':c', $cedula);
    $stmt->execute();
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Content-Type: text/plain; charset=utf-8');

    if (!$u) {
        echo "Usuario NO encontrado para cédula $cedula\n";
        exit;
    }

    echo "Usuario encontrado: id={$u['id']}, estado={$u['estado']}, deleted_at={$u['deleted_at']}\n";
    echo "Hash almacenado: " . substr($u['contrasena'],0,60) . "...\n\n";

    $ok = password_verify($clear, $u['contrasena']);
    echo "password_verify('{$clear}', stored_hash) => " . ($ok ? "TRUE\n" : "FALSE\n");

    // Mostrar si hash parece bcrypt:
    $isBcrypt = (bool) preg_match('/^\$2[ayb]\$/', $u['contrasena']);
    echo "¿Hash parece bcrypt? " . ($isBcrypt ? "SI\n" : "NO\n");

    // Si NO es bcrypt, mostrar sha256 / texto plano posibilidad
    if (!$isBcrypt) {
        echo "Hash no bcrypt: length=" . strlen($u['contrasena']) . "\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
