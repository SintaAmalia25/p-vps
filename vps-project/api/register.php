<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

require_once '../config/database.php';

$username = $_POST['username'] ?? '';
$nis = $_POST['nis'] ?? '';
$name = $_POST['name'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($nis) || empty($name) || empty($password)) {
    echo json_encode(['error' => 'Semua field harus diisi']);
    exit();
}

if (strlen($password) < 6) {
    echo json_encode(['error' => 'Password minimal 6 karakter']);
    exit();
}

// Cek duplikasi
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR nis = ?");
$stmt->execute([$username, $nis]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'Username atau NIS sudah digunakan']);
    exit();
}

// Hash password dan simpan
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, name, nis, role) VALUES (?, ?, ?, ?, 'student')");
if ($stmt->execute([$username, $hashed_password, $name, $nis])) {
    echo json_encode(['success' => true, 'message' => 'Registrasi berhasil!']);
} else {
    echo json_encode(['error' => 'Terjadi kesalahan saat registrasi']);
}
?>