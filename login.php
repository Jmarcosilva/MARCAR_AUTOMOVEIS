<?php
require_once __DIR__ . '/src/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $pdo = dbConnect();
    $stmt = $pdo->prepare("SELECT id, password_hash, fullname FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // autentica
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'] ?? $username;
        header('Location: index.php');
        exit;
    } else {
        $error = "Usuário ou senha inválidos.";
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Login - Marcar Automóveis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card bg-secondary text-light">
          <div class="card-body">
            <h4 class="card-title mb-3">Entrar</h4>
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
            <?php endif; ?>
            <form method="post" action="">
              <div class="mb-3">
                <label class="form-label">Usuário</label>
                <input name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Senha</label>
                <input name="password" type="password" class="form-control" required>
              </div>
              <div class="mb-3">
              <button class="btn btn-danger w-100">Entrar</button>
              </div>
            </form>

            <hr class="my-3">
            
            <div class="mb-3">
              <a href="user_new.php">
                <button class="btn btn-primary w-100">Ainda não tem conta? Cadastre-se</button>
              </a>
            </div>


          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
