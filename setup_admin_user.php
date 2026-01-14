<?php
$host = "localhost";
$db_name = "biblioteca_sistema_superarse";
$username = "root";
$password = "Patoboris123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar usuarios admin
    $stmt = $conn->prepare("SELECT id, cedula, nombre, apellido, email, rol_id, estado FROM usuarios WHERE rol_id = 1");
    $stmt->execute();
    $adminUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($adminUsers) > 0) {
        echo "✓ Admin encontrado(s):\n";
        foreach ($adminUsers as $admin) {
            echo "  ID: {$admin['id']}, Cédula: {$admin['cedula']}, Nombre: {$admin['nombre']} {$admin['apellido']}, Estado: {$admin['estado']}\n";
        }
    } else {
        echo "✗ No hay usuarios administrador. Vamos a crear uno.\n";
        
        // Crear admin de prueba
        $cedula = '9999999999';
        $nombre = 'Administrador';
        $apellido = 'Sistema';
        $email = 'admin@superarse.edu';
        $contrasena = password_hash('admin123', PASSWORD_BCRYPT);
        $estado = 'ACTIVO';
        
        $stmt = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, apellido, cedula, email, contrasena, estado) VALUES (1, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellido, $cedula, $email, $contrasena, $estado]);
        
        echo "✓ Admin creado: $cedula / admin123\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>
