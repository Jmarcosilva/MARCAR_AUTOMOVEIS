<!--vehicles.php-->
<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/auth.php';
require_login();

$pdo = dbConnect();
$user_id = $_SESSION['user_id'];

// busca veículos do usuário
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE user_id = :uid ORDER BY created_at DESC");
$stmt->execute(['uid' => $user_id]);
$vehicles = $stmt->fetchAll();
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Painel - Veículos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-dark text-light">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="actions/assets/img/logo.png" height="40" alt="logo"> Marcar Automóveis
      </a>
      <div>
        <span class="me-3"> <i class="bi bi-person-circle"></i> Olá, <?=htmlspecialchars($_SESSION['user_name'])?></span>
        <a class="btn btn-outline-light me-2" href="vehicle_form.php">Novo Veículo</a>
        <a class="btn btn-outline-light me-2" href="index.php">Home</a>
        <a class="btn btn-danger" href="logout.php">Sair</a>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <h3>Meus Veículos</h3>
    <table class="table table-dark table-striped">
      <thead>
        <tr><th>Título</th><th>Ano</th><th>Preço</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($vehicles as $v): ?>
          <tr>
            <td><?=htmlspecialchars($v['title'])?></td>
            <td><?=htmlspecialchars($v['year'])?></td>
            <td>R$ <?=number_format($v['price'],2,',','.')?></td>
            <td>
              <a href="vehicle_form.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-light">Editar</a>
              <form action="actions/vehicle_action.php" method="post" style="display:inline-block" onsubmit="return confirm('Confirma exclusão?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $v['id'] ?>">
                <button class="btn btn-sm btn-danger">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php
  require_once __DIR__ . '/footer.php';
  ?>

</body>
</html>
