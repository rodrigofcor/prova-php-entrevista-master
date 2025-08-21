<?php
require 'connection.php';

$connection = new Connection();
$colors = $connection->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_ASSOC);
?>

<form action="store_user.php" method="post">
    <label>Nome:</label><br>
    <input type="text" name="name"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Cores:</label><br>
    <?php foreach ($colors as $color): ?>
        <label>
            <input type="checkbox" name="colors_id[]" value="<?= $color['id'] ?>"><?= $color['name'] ?>
        </label><br>
    <?php endforeach; ?>

    <br>
    <input type="submit" value="Salvar">
</form>