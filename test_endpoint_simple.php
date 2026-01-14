<?php
// test_endpoint_simple.php - Prueba directa del endpoint

// Crear sesión simulada
session_start();
$_SESSION['id_usuario'] = 1;
$_SESSION['rol_id'] = 1;
$_SESSION['cedula'] = '1900000000';

// Establecer el REQUEST_METHOD
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/SuperarseBiblioteca/public/admin/usuarios/roles';

// Incluir el index.php para que maneje la ruta
chdir('/xampp/htdocs/SuperarseBiblioteca/public');
include 'index.php';
?>
