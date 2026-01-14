<?php
// test_roles_endpoint.php
session_start();
$_SESSION['id_usuario'] = 1;
$_SESSION['rol_id'] = 1;

// Simular la solicitud al endpoint
$_SERVER['REQUEST_METHOD'] = 'GET';

require 'app/Controllers/AdminController.php';
require 'app/Models/UserModel.php';
require 'app/Models/Database.php';

$controller = new AdminController();
$controller->getRolesJson();
?>
