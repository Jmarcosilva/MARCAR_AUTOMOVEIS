<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/auth.php';
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Novo Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

    <div class="container py-4">

        <h3>Cadastrar Novo Usuário</h3>

        <!-- MENSAGEM DE SUCESSO -->
        <?php if (!empty($_GET['ok'])): ?>
        <div class="alert alert-success text-center">
            Usuário cadastrado com sucesso! <br><br>
            <a href="index.php" class="btn btn-light btn-sm">OK</a>
        </div>

        <?php else: ?>

        <!-- MENSAGENS DE ERRO -->
        <?php if (!empty($_GET['erro'])): ?>
        <?php if ($_GET['erro'] === 'duplicado'): ?>
        <div class="alert alert-danger">
            Este nome de usuário já existe. Tente outro nome.
        </div>

        <?php elseif ($_GET['erro'] === 'campos'): ?>
        <div class="alert alert-warning">
            Preencha todos os campos!
        </div>

        <?php else: ?>
        <div class="alert alert-danger">
            Erro ao salvar no banco de dados.
        </div>
        <?php endif; ?>

        <?php endif; ?>


        <!-- FORMULÁRIO-->
        <form method="post" action="actions/user_action.php">

            <input type="hidden" name="action" value="create">

            <div class="mb-3">
                <label class="form-label">Nome completo</label>
                <input class="form-control" name="fullname" required placeholder="Ex: João Marcos">
            </div>

            <div class="mb-3">
                <label class="form-label">Usuário</label>
                <input class="form-control" name="username" required placeholder="Ex: admin">
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button class="btn btn-danger">Criar Usuário</button>
            <a class="btn btn-secondary" href="vehicles.php">Voltar</a>
        </form>

        <?php endif; ?>

    </div>

</body>
</html>
