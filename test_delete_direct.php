<?php
require 'app/Models/Database.php';
require 'app/Models/UserModel.php';

$db = Database::getConnection();
$stmt = $db->prepare("SELECT id, nombre FROM usuarios WHERE rol_id != 1 AND deleted_at IS NULL LIMIT 1");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "No hay usuario para borrar\n";
    exit;
}
$id = $user['id'];

$userModel = new UserModel();
$ok = $userModel->delete($id);
if ($ok) echo "UserModel->delete returned true\n";
else echo "UserModel->delete failed\n";

$stmt = $db->prepare('SELECT id, estado, deleted_at FROM usuarios WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();
$check = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Post-check: ID {$check['id']}, estado={$check['estado']}, deleted_at={$check['deleted_at']}\n";
?>