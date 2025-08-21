<?php

require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($name)) {
        echo "Por favor informe o nome.";
        exit;
    }

    if (empty($email)) {
        echo "Por favor informe o email.";
        exit;
    }

    $connection = new Connection();

    $stmt = $connection->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);

    header("Location: index.php");
    exit;
}