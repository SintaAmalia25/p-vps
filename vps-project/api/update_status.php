<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

if (!is_admin()) {
    header('Location: /auth/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/dashboard.php');
    exit();
}

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

if (empty($id) || empty($status) || !in_array($status, ['processing', 'resolved'])) {
    $_SESSION['error'] = 'Data tidak valid';
    header('Location: /admin/dashboard.php');
    exit();
}

$stmt = $pdo->prepare("UPDATE complaints SET status = ? WHERE id = ?");
if ($stmt->execute([$status, $id])) {
    $_SESSION['success'] = 'Status pengaduan berhasil diperbarui';
} else {
    $_SESSION['error'] = 'Gagal memperbarui status';
}

header('Location: /admin/dashboard.php');
exit();
?>