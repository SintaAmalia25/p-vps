<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

require_once '../config/database.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['error' => 'Username dan password harus diisi']);
    exit();
}

$stmt = $pdo->prepare("SELECT id, username, password, name, nis, role FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['nis'] = $user['nis'];
    $_SESSION['role'] = $user['role'];
    
    echo json_encode([
        'success' => true,
        'role' => $user['role'],
        'name' => $user['name']
    ]);
} else {
    echo json_encode(['error' => 'Username atau password salah']);
}
?>