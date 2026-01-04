<?php
header('Content-Type: application/json');

require_once '../includes/auth.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Submit pengaduan
    if (!is_logged_in() || $_SESSION['role'] !== 'student') {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit();
    }
    
    $name = $_POST['name'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    if (empty($name) || empty($kelas) || empty($jenis) || empty($judul) || empty($deskripsi)) {
        echo json_encode(['error' => 'Semua field wajib diisi']);
        exit();
    }
    
    // Handle file upload
    $file_path = null;
    if (!empty($_FILES['file']['name'])) {
        $upload_result = upload_file($_FILES['file']);
        if (is_string($upload_result) && strpos($upload_result, 'Gagal') !== false) {
            echo json_encode(['error' => $upload_result]);
            exit();
        } else {
            $file_path = $upload_result;
        }
    }
    
    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO complaints (student_id, student_name, nis, kelas, jenis, judul, deskripsi, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $nis = $_SESSION['nis'];
    if ($stmt->execute([$_SESSION['user_id'], $name, $nis, $kelas, $jenis, $judul, $deskripsi, $file_path])) {
        echo json_encode(['success' => true, 'message' => 'Pengaduan berhasil dikirim!']);
    } else {
        echo json_encode(['error' => 'Terjadi kesalahan saat mengirim pengaduan.']);
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil semua pengaduan (untuk admin)
    if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit();
    }
    
    $complaints = get_all_complaints($pdo);
    echo json_encode($complaints);
    
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>