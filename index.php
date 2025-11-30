<?php
require_once __DIR__ . '/src/config.php';
session_start();

$pdo = dbConnect();
$stmt = $pdo->query("SELECT id, title, year, price, image_path, description 
                     FROM vehicles 
                     ORDER BY created_at DESC "); //TIREI O LIMIT 6

$vehicles = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <title>Marcar Automóveis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-dark text-light">

<!--MENU DE NAVEGAÇÃO-->
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="actions/assets/img/logo.png" height="40" alt="logo"> Marcar Automóveis
    </a>
    <div>
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="me-3"><i class="bi bi-person-circle"></i> Olá,<?=htmlspecialchars($_SESSION['user_name'])?></span>
        <a class="btn btn-outline-light me-2" href="vehicles.php">Meus Veículos</a>
        <a class="btn btn-danger" href="logout.php">Sair</a>
      <?php else: ?>
        <a class="btn btn-outline-light" href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container text-center py-5">

  <h2 class="mb-4">Veja aqui todos os veículos disponíveis para venda</h2>

  <!-- FILTROS -->
  <div class="row justify-content-center mb-4">
    <div class="col-md-3">
      <input type="number" id="filterYear" class="form-control" placeholder="Filtrar por ano">
    </div>
    <div class="col-md-3">
      <input type="number" id="filterPrice" class="form-control" placeholder="Filtrar por preço máximo">
    </div>
    <div class="col-md-2">
      <button class="btn btn-outline-light w-100" id="btnFilter">Filtrar</button>
    </div>
  </div>

  <div class="row justify-content-center g-4" id="vehicleList">

    <?php foreach ($vehicles as $v): ?>
      <div class="col-sm-6 col-md-4 vehicle-item" 
           data-year="<?= $v['year'] ?>" 
           data-price="<?= $v['price'] ?>">

        <div class="card bg-secondary text-light">
          <img src="<?=htmlspecialchars($v['image_path'])?>" class="card-img-top" style="height:220px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($v['title'])?></h5>
            <p class="card-text">Ano: <?=htmlspecialchars($v['year'])?> • R$ <?=number_format($v['price'],2,',','.')?></p>
            <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modal<?= $v['id'] ?>">Ver</button>
          </div>
        </div>
      </div>

      <!-- MODAL INDIVIDUAL -->
      <div class="modal fade" id="modal<?= $v['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content bg-dark text-light">
            <div class="modal-header">
              <h5 class="modal-title"><?=htmlspecialchars($v['title'])?></h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <img src="<?=htmlspecialchars($v['image_path'])?>" class="img-fluid mb-3">
              <p>Ano: <?=htmlspecialchars($v['year'])?></p>
              <p>Preço: R$ <?=number_format($v['price'],2,',','.')?></p>
              <p><strong>Descrição:</strong> <?= htmlspecialchars($v['description'] ?? 'Sem descrição') ?></p>
            </div>
          </div>
        </div>
      </div>

    <?php endforeach; ?>

  </div>
</main>

<footer class="bg-secondary text-center text-light py-4">
  &copy; <?=date('Y')?> Marcar Automóveis - Todos os direitos reservados
</footer>

<!-- JS BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS INTERNO -->
<script src="actions\assets\js\script.js"></script>

</body>
</html>
