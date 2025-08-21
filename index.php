<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teste VersoTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body class="bg-light">

<?php
require 'connection.php';

$connection = new Connection();

$users = $connection->query("SELECT * FROM users")->fetchAll(PDO::FETCH_OBJ);
$colors = $connection->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_OBJ);
$userColors = $connection->query("SELECT * FROM user_colors")->fetchAll(PDO::FETCH_OBJ);

$userColorsArr = [];
foreach ($userColors as $userColor) {
    if (!isset($userColorsArr[$userColor->user_id])) {
        $userColorsArr[$userColor->user_id] = [];
    }
    $userColorsArr[$userColor->user_id][] = $userColor->color_id;
}
?>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="w-100">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Usuários</h2>
      <a class="btn btn-primary" href="create_user.php">Novo usuário</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>    
            <th>Nome</th>    
            <th>Email</th>
            <?php foreach ($colors as $color): ?>
              <th><?= htmlspecialchars($color->name) ?></th>
            <?php endforeach; ?>
            <th>Ação</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= $user->id ?></td>
              <td><?= htmlspecialchars($user->name) ?></td>
              <td><?= htmlspecialchars($user->email) ?></td>
              <?php foreach ($colors as $color): ?>
                <td><?= in_array($color->id, $userColorsArr[$user->id] ?? []) ? '✔️' : '' ?></td>
              <?php endforeach; ?>
              <td>
                <a class="btn btn-sm btn-success" href="edit_user.php?id=<?= $user->id ?>">Editar</a>
                <a class="btn btn-sm btn-danger" href="delete_user.php?id=<?= $user->id ?>" onclick="return confirm('Tem certeza que deseja excluir o usuário <?= addslashes($user->name) ?>?')">Excluir</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
