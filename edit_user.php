<?php

require 'connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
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

$colors = $connection->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $connection->prepare("SELECT color_id FROM user_colors WHERE user_id = ?");
$stmt->execute([$id]);
$userColors = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'color_id');

?>

<form action='update_user.php' method='post'>
    <input type='hidden' name='id' value='<?= $user['id'] ?>'>

    <label>Nome:</label><br>
    <input type='text' name='name' value='<?= $user['name'] ?>' required><br><br>

    <label>Email:</label><br>
    <input type='email' name='email' value='<?= $user['email'] ?>' required><br><br>

    <label>Cores:</label><br>
    <?php foreach ($colors as $color): ?>
        <label>
            <input type="checkbox" name="colors_id[]" value="<?= $color['id'] ?>"
                <?= in_array($color['id'], $userColors) ? 'checked' : '' ?>>
            <?= $color['name'] ?>
        </label><br>
    <?php endforeach; ?>

    <br>
    <input type='submit' value='Salvar'>
</form>
