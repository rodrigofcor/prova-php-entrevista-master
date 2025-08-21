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
$colors = $connection->query("SELECT * FROM colors")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h2 class="mb-4">Novo Usuário</h2>

        <form action="store_user.php" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Nome:</label>
            <input type="text" class="form-control" name="name" id="name" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" id="email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Cores:</label>
            <?php foreach ($colors as $color): ?>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="colors_id[]" value="<?= $color['id'] ?>" id="color_<?= $color['id'] ?>">
                <label class="form-check-label" for="color_<?= $color['id'] ?>">
                  <?= htmlspecialchars($color['name']) ?>
                </label>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-secondary">Voltar</a>
            <input type="submit" class="btn btn-primary" value="Salvar">
          </div>
        </form>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
