<?php
require 'app/Models/Database.php';

// Cambiar directorio de trabajo a public para que los require relativos funcionen
chdir(__DIR__ . '/public');
require '../app/Controllers/AdminController.php';

// Simular sesión admin
if (session_status() == PHP_SESSION_NONE) session_start();
$_SESSION['id_usuario'] = 1;
$_SESSION['rol_id'] = 1;

// Tomar primer usuario no-admin
$db = Database::getConnection();
$stmt = $db->prepare("SELECT id, nombre FROM usuarios WHERE rol_id != 1 AND deleted_at IS NULL LIMIT 1");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "No hay usuario de prueba\n";
    exit;
}
$id = $user['id'];

// Preparar POST
$_POST['id'] = $id;
$_SERVER['REQUEST_METHOD'] = 'POST';

$controller = new AdminController();
// Llamar método
ob_start();
$controller->deleteUser();
$res = ob_get_clean();

echo "Endpoint response: $res\n";

// Comprobar BD
$stmt = $db->prepare('SELECT id, estado, deleted_at FROM usuarios WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();
$check = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Post-check: ID {$check['id']}, estado={$check['estado']}, deleted_at={$check['deleted_at']}\n";
?>