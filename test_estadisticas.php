<?php
session_start();
$_SESSION['rol_id'] = 1; // Admin

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/SuperarseBiblioteca/public/estadisticas/api';

chdir(__DIR__ . '/public');
include 'index.php';
?>