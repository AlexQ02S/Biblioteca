<?php
// test_delete_user.php
require 'app/Models/Database.php';

// 1) Conectar y listar usuarios (no-admin)
try {
    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT id, nombre, apellido, cedula, rol_id, estado FROM usuarios WHERE rol_id != 1 AND deleted_at IS NULL LIMIT 5");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($users)) {
        echo "No hay usuarios no-admin para probar\n";
        exit;
    }

    echo "Usuarios disponibles:\n";
    foreach ($users as $u) {
        echo "  ID: {$u['id']} - {$u['nombre']} {$u['apellido']} (ced: {$u['cedula']}) estado: {$u['estado']}\n";
    }

    $testId = $users[0]['id'];
    echo "\nProbando eliminación del usuario ID: $testId\n";

    // 2) Llamar al endpoint vía index.php (simular petición)
    $_SESSION = [];
    session_start();
    $_SESSION['id_usuario'] = 1; // admin
    $_SESSION['rol_id'] = 1;

    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_SERVER['REQUEST_URI'] = '/SuperarseBiblioteca/public/admin/usuarios/delete';

    // Preparar body
    $body = json_encode(['id' => $testId]);
    // Simular php://input
    file_put_contents('php://memory', $body);

    // Cambiar working dir a public e incluir index
    chdir(__DIR__ . '/public');
    ob_start();
    include 'index.php';
    $output = ob_get_clean();

    echo "Endpoint response: $output\n";

    // 3) Comprobar BD para deleted_at
    chdir(__DIR__);
    $stmt = $db->prepare('SELECT id, estado, deleted_at FROM usuarios WHERE id = :id');
    $stmt->bindParam(':id', $testId);
    $stmt->execute();
    $check = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "Post-check: ID {$check['id']}, estado={$check['estado']}, deleted_at={$check['deleted_at']}\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>