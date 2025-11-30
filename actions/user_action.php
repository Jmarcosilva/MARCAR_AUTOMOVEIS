<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/auth.php';

$pdo = dbConnect();
$action = $_POST['action'] ?? null;

if ($action === 'create') {

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($fullname) || empty($username) || empty($password)) {
        header("Location: ../user_new.php?erro=campos");
        exit;
    }

    // Criptografar senha
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {

        $stmt = $pdo->prepare("
            INSERT INTO users (username, password_hash, fullname)
            VALUES (:u, :p, :f)
        ");

        $stmt->execute([
            'u' => $username,
            'p' => $password_hash,
            'f' => $fullname
        ]);

        // SUCESSO → volta para o formulário com "ok=1"
        header("Location: ../user_new.php?ok=1");
        exit;

    } catch (PDOException $e) {

        // Código 23000 → chave duplicada
        if ($e->getCode() == "23000") {
            header("Location: ../user_new.php?erro=duplicado");
            exit;
        }

        // Outros erros
        header("Location: ../user_new.php?erro=banco");
        exit;
    }
}

header("Location: ../user_new.php");
exit;
