<!--vehicle_form.php-->
<?php
  require_once __DIR__ . '/src/config.php';
  require_once __DIR__ . '/src/auth.php';
  require_login();

  $pdo = dbConnect();
  $user_id = $_SESSION['user_id'];

  $id = $_GET['id'] ?? null;
  $vehicle = null;

  if ($id) {
      $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = :id AND user_id = :uid");
      $stmt->execute(['id' => $id, 'uid' => $user_id]);
      $vehicle = $stmt->fetch();
  }
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title><?= $vehicle ? 'Editar' : 'Novo' ?> Veículo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
  <div class="container py-4">
    <h3><?= $vehicle ? 'Editar' : 'Novo' ?> Veículo</h3>

    <!--FORMULARIO-->
    <form action="actions/vehicle_action.php" method="post"
      <?= $vehicle ? "onsubmit=\"return confirm('Confirmar edição do registro?')\"" : "" ?> 
      enctype="multipart/form-data">

      <input type="hidden" name="action" value="<?= $vehicle ? 'update' : 'create' ?>">

      <?php if ($vehicle): ?>
        <input type="hidden" name="id" value="<?= $vehicle['id'] ?>">
      <?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Título</label>
        <input class="form-control" name="title" required value="<?= $vehicle['title'] ?? '' ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Ano</label>
        <input class="form-control" name="year" type="number" value="<?= $vehicle['year'] ?? '' ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Preço</label>
        <input class="form-control" name="price" type="text" value="<?= $vehicle['price'] ?? '' ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Imagem do veículo</label>
        <input type="file" class="form-control" name="image">
        <?php if (!empty($vehicle['image_path'])): ?>
          <p class="mt-2">Imagem atual:</p>
          <img src="/MARCAR_AUTOMOVEIS/<?= $vehicle['image_path'] ?>" width="200" class="img-thumbnail">
        <?php endif; ?>
      </div>

      <?php if ($vehicle): ?>
        <input type="hidden" name="old_image" value="<?= $vehicle['image_path'] ?>">
      <?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea class="form-control" name="description"><?= $vehicle['description'] ?? '' ?></textarea>
      </div>

      <button class="btn btn-danger"><?= $vehicle ? 'Atualizar' : 'Criar' ?></button>
      <a class="btn btn-secondary" href="vehicles.php">Voltar</a>

    </form>
  </div>
</body>
</html>
