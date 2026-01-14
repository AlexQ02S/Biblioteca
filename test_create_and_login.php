<?php
require 'app/Models/Database.php';
require 'app/Models/UserModel.php';

try {
    $userModel = new UserModel();

    // Datos de prueba (asegúrate que cedula/email sean únicos)
    $cedula = '080000000' . rand(10,99);
    $email = 'estudiante' . rand(100,999) . '@test.local';
    $password = 'PassTest123!';

    $data = [
        'rol_id' => 2, // Estudiante
        'nombre' => 'Test',
        'apellido' => 'Estudiante',
        'cedula' => $cedula,
        'email' => $email,
        'telefono' => '0999999999',
        'direccion' => 'Calle Prueba',
        'carrera' => 'Ingenieria',
        'rol_docente' => null,
        'contrasena' => $password
    ];

    $id = $userModel->create($data);
    if ($id) {
        echo "Usuario creado con ID: $id\n";

        // Intentar login
        $verify = $userModel->verifyCredentials($cedula, $password);
        if ($verify) {
            echo "Login OK. Usuario verificado: " . json_encode($verify) . "\n";
        } else {
            echo "Login falló para cedula $cedula con la contraseña proporcionada.\n";
        }
    } else {
        echo "No se pudo crear el usuario (posible duplicado).\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>