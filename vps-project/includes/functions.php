<?php
// Upload file dengan validasi
function upload_file($file, $upload_dir = '../assets/uploads/') {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $file_name = $file['name'];
    $file_size = $file['size'];
    $file_tmp = $file['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Validasi ukuran file
    if ($file_size > $max_size) {
        return 'File terlalu besar (maksimal 5MB)';
    }
    
    // Validasi tipe file
    if (!in_array($file_ext, $allowed_types)) {
        return 'Tipe file tidak diizinkan';
    }
    
    // Generate nama file unik
    $new_file_name = uniqid('complaint_', true) . '.' . $file_ext;
    $upload_path = $upload_dir . $new_file_name;
    
    // Pastikan direktori upload ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Pindahkan file
    if (move_uploaded_file($file_tmp, $upload_path)) {
        return '/assets/uploads/' . $new_file_name;
    } else {
        return 'Gagal mengupload file';
    }
}

// Format tanggal
function format_date($date) {
    return date('d M Y H:i', strtotime($date));
}

// Ambil semua pengaduan (untuk admin)
function get_all_complaints($pdo) {
    $stmt = $pdo->query("SELECT * FROM complaints ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

// Ambil pengaduan berdasarkan ID
function get_complaint_by_id($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Hitung statistik pengaduan
function get_complaint_stats($pdo) {
    $stats = [
        'total' => 0,
        'pending' => 0,
        'processing' => 0,
        'resolved' => 0
    ];
    
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM complaints GROUP BY status");
    $results = $stmt->fetchAll();
    
    foreach ($results as $row) {
        $stats[$row['status']] = $row['count'];
        $stats['total'] += $row['count'];
    }
    
    return $stats;
}
?>