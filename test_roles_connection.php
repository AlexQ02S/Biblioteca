<?php
// Conexión directa para prueba
$host = "localhost";
$db_name = "biblioteca_sistema_superarse";
$username = "root";
$password = "Patoboris123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Conexión exitosa a la BD\n";
    
    // Verificar tabla roles
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM roles");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Total de roles en BD: " . $result['count'] . "\n\n";
    
    // Listar todos los roles
    $stmt = $conn->prepare("SELECT id, nombre, descripcion, estado FROM roles");
    $stmt->execute();
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Roles encontrados:\n";
    foreach ($roles as $rol) {
        echo "  ID: {$rol['id']}, Nombre: {$rol['nombre']}, Estado: {$rol['estado']}\n";
    }
    
    // Listar solo roles ACTIVOS
    echo "\n--- Roles ACTIVOS ---\n";
    $stmt = $conn->prepare("SELECT id, nombre, descripcion FROM roles WHERE estado = 'ACTIVO' ORDER BY nombre ASC");
    $stmt->execute();
    $activeRoles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "JSON Response:\n";
    echo json_encode(['success' => true, 'data' => $activeRoles], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    echo "✗ Error de conexión: " . $e->getMessage() . "\n";
}
?>
