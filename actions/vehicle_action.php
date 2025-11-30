<!--vehicle_action.php-->
<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/auth.php';
require_login();

$pdo = dbConnect();
$user_id = $_SESSION['user_id'];

$action = $_POST['action'] ?? null;

// PROCESSAR UPLOAD

$image_path = null;

if (!empty($_FILES['image']['name'])) {

    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($_FILES['image']['type'], $allowed)) {
        die("Tipo de imagem inválido");
    }

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        die("Imagem muito grande (máx. 5MB)");
    }

    $uploadDir = __DIR__ . '/assets/uploads/vehicles/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;

    $path = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        die("Erro ao mover o arquivo!");
    }

    // Caminho para exibir no navegador
    // /MARCAR AUTOMOVEIS/actions/assets/uploads/vehicles/arquivo.jpg
    $image_path = 'actions/assets/uploads/vehicles/' . $filename;
}

// CREATE-
if ($action === 'create') {

    $stmt = $pdo->prepare("
        INSERT INTO vehicles (user_id, title, year, price, image_path, description)
        VALUES (:uid, :title, :year, :price, :img, :desc)
    ");

    $stmt->execute([
        'uid'   => $user_id,
        'title' => $_POST['title'],
        'year'  => $_POST['year'] ?: null,
        'price' => str_replace(['.', ','], ['', '.'], $_POST['price']),
        'img'   => $image_path,
        'desc'  => $_POST['description']
    ]);

    header("Location: /MARCAR_AUTOMOVEIS/vehicles.php");
    exit;
}

// UPDATE
if ($action === 'update') {

    if (!$image_path) {
        $image_path = $_POST['old_image'];
    }

    $stmt = $pdo->prepare("
        UPDATE vehicles
        SET title = :title, year = :year, price = :price,
            image_path = :img, description = :desc
        WHERE id = :id AND user_id = :uid
    ");

    $stmt->execute([
        'title' => $_POST['title'],
        'year'  => $_POST['year'] ?: null,
        'price' => str_replace(['.', ','], ['', '.'], $_POST['price']),
        'img'   => $image_path,
        'desc'  => $_POST['description'],
        'id'    => $_POST['id'],
        'uid'   => $user_id
    ]);

    header("Location: /MARCAR_AUTOMOVEIS/vehicles.php");
    exit;
}

// DELETE
if ($action === 'delete') {

    // 1 — Buscar o registro para excluir também a imagem
    $stmt = $pdo->prepare("
        SELECT image_path FROM vehicles 
        WHERE id = :id AND user_id = :uid
    ");
    $stmt->execute([
        'id'  => $_POST['id'],
        'uid' => $user_id
    ]);

    $veh = $stmt->fetch();

    if ($veh) {

        // 2 — Excluir imagem do servidor (se existir)
        if (!empty($veh['image_path'])) {

            // caminho completo
            $fullPath = __DIR__ . '/../' . $veh['image_path'];

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        // 3 — Excluir o veículo do banco
        $stmt = $pdo->prepare("
            DELETE FROM vehicles 
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute([
            'id'  => $_POST['id'],
            'uid' => $user_id
        ]);
    }

    header("Location: /MARCAR_AUTOMOVEIS/vehicles.php");
    exit;
}
