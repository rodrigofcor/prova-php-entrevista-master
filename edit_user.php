<?php
require 'connection.php';

$id = $_GET['id'];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}

$connection = new Connection();
$stmt = $connection->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php");
    exit;
}
?>

<form action="update_user.php" method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <label>Nome:</label><br>
    <input type="text" name="name" value="<?= $user['name'] ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br>

    <input type="submit" value="Salvar">
</form>
