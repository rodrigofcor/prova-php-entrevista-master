<?php

require 'connection.php';

$id = $_POST['id'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$colorsId = $_POST['colors_id'] ?? [];

if (!isset($id) || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

if (empty($name)) {
    echo "Por favor informe o nome.";
    exit;
}

if (empty($email)) {
    echo "Por favor informe o email.";
    exit;
}

$connection = new Connection();
$stmt = $connection->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
$stmt->execute([$name, $email, $id]);

$connection->updateUserColors($id, $colorsId);

header("Location: index.php");
exit;
