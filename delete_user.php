<?php

require 'connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $connection = new Connection();

    $stmt = $connection->query("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit();
} 

header("Location: index.php");