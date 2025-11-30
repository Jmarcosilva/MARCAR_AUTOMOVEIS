<?php
require_once __DIR__ . '/../src/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $pdo = dbConnect();
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, fullname) VALUES (:u,:p,:f)");
    try {
        $stmt->execute(['u'=>$username,'p'=>$hash,'f'=>$fullname]);
        header('Location: /login.php');
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
}
?>

