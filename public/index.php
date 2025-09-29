<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/csrf.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../config/db.php';

auth_start();
$u = auth_user();
$r = $_GET['r'] ?? 'home';

// ===== Bootstrap inicial: crea admin y usuario demo si no existen =====
function ensure_bootstrap(): void {
    $pdo = db();
    // ¿Hay algún usuario ya?
    $exists = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($exists > 0) return;

    // Crea admin y un usuario demo con contraseñas hasheadas
    $adminHash = password_hash('admin123', PASSWORD_BCRYPT);
    $userHash  = password_hash('user123',  PASSWORD_BCRYPT);

    $stmt = $pdo->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');
    $stmt->execute(['Admin', 'admin@demo.test', $adminHash, 'admin']);
    $stmt->execute(['Usuario Demo', 'user@demo.test', $userHash, 'user']);
}
ensure_bootstrap();
// ======================================================================

function fetch_all_lodgings(): array {
    $pdo = db();
    $stmt = $pdo->query('SELECT id, title, description, price_per_night, city, address, image_url FROM lodgings ORDER BY id DESC');
    return $stmt->fetchAll();
}

function fetch_user_lodgings(int $user_id): array {
    $pdo = db();
    $stmt = $pdo->prepare('
        SELECT l.id, l.title, l.description, l.price_per_night, l.city, l.address, l.image_url
        FROM user_lodgings ul
        JOIN lodgings l ON l.id = ul.lodging_id
        WHERE ul.user_id = ?
        ORDER BY ul.created_at DESC
    ');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function add_user_lodging(int $user_id, int $lodging_id): void {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT 1 FROM user_lodgings WHERE user_id=? AND lodging_id=?');
    $stmt->execute([$user_id, $lodging_id]);
    if ($stmt->fetch()) return;
    $stmt = $pdo->prepare('INSERT INTO user_lodgings(user_id, lodging_id) VALUES(?, ?)');
    $stmt->execute([$user_id, $lodging_id]);
}

function remove_user_lodging(int $user_id, int $lodging_id): void {
    $pdo = db();
    $stmt = $pdo->prepare('DELETE FROM user_lodgings WHERE user_id=? AND lodging_id=?');
    $stmt->execute([$user_id, $lodging_id]);
}

function admin_add_lodging(array $data): bool {
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO lodgings(title, description, price_per_night, city, address, image_url) VALUES(?, ?, ?, ?, ?, ?)');
    return $stmt->execute([
        $data['title'],
        $data['description'],
        $data['price'],
        $data['city'],
        $data['address'],
        $data['image_url'] ?: null,
    ]);
}

// Rutas
switch ($r) {
    case 'home':
        $lodgings = fetch_all_lodgings();
        $user = $u;
        require __DIR__ . '/../views/landing.php';
        break;

    case 'register':
        if (is_post()) {
            csrf_verify();
            $ok = auth_register(trim($_POST['name'] ?? ''), trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
            if ($ok) redirect('/?r=login');
            $error = 'No se pudo registrar (¿email ya existe?)';
        }
        require __DIR__ . '/../views/register.php';
        break;

    case 'login':
        if (is_post()) {
            csrf_verify();
            $ok = auth_login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
            if ($ok) redirect('/?r=account');
            $error = 'Credenciales inválidas';
        }
        require __DIR__ . '/../views/login.php';
        break;

    case 'logout':
        auth_logout();
        redirect('/?r=home');
        break;

    case 'account':
        auth_require();
        $my = fetch_user_lodgings((int)$u['id']);
        require __DIR__ . '/../views/account.php';
        break;

    case 'account_add':
        auth_require();
        if (is_post()) {
            csrf_verify();
            $lodging_id = (int)($_POST['lodging_id'] ?? 0);
            if ($lodging_id) add_user_lodging((int)$u['id'], $lodging_id);
        }
        redirect('/?r=account');
        break;

    case 'account_remove':
        auth_require();
        if (is_post()) {
            csrf_verify();
            $lodging_id = (int)($_POST['lodging_id'] ?? 0);
            if ($lodging_id) remove_user_lodging((int)$u['id'], $lodging_id);
        }
        redirect('/?r=account');
        break;

    case 'admin_add':
        auth_require();
        if (!auth_is_admin()) { http_response_code(403); echo 'Prohibido'; exit; }
        if (is_post()) {
            csrf_verify();
            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'price' => (float)($_POST['price'] ?? 0),
                'city' => trim($_POST['city'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'image_url' => trim($_POST['image_url'] ?? ''),
            ];
            if (!$data['title'] || !$data['description'] || !$data['price'] || !$data['city'] || !$data['address']) {
                $error = 'Todos los campos obligatorios deben completarse.';
            } else {
                $ok = admin_add_lodging($data);
            }
        }
        require __DIR__ . '/../views/admin_add.php';
        break;

    default:
        http_response_code(404);
        echo 'Ruta no encontrada';
}
