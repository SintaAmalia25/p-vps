<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    if (empty($name) || empty($kelas) || empty($jenis) || empty($judul) || empty($deskripsi)) {
        $error = 'Semua field wajib diisi';
    } else {
        // Handle file upload
        $file_path = null;
        if (!empty($_FILES['file']['name'])) {
            $upload_result = upload_file($_FILES['file']);
            if (is_string($upload_result) && strpos($upload_result, 'Gagal') !== false) {
                $error = $upload_result;
            } else {
                $file_path = $upload_result;
            }
        }
        
        if (!$error) {
            // Insert complaint ke database
            $stmt = $pdo->prepare("INSERT INTO complaints (student_id, student_name, nis, kelas, jenis, judul, deskripsi, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $nis = $_SESSION['nis'];
            if ($stmt->execute([$_SESSION['user_id'], $name, $nis, $kelas, $jenis, $judul, $deskripsi, $file_path])) {
                $success = 'Pengaduan berhasil dikirim! Terima kasih atas aspirasi Anda.';
            } else {
                $error = 'Terjadi kesalahan saat mengirim pengaduan.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan - Sistem Pengaduan Aspirasi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS yang sama seperti implementasi sebelumnya */
        :root {
            --primary: #4338ca;
            --primary-dark: #3730a3;
            --primary-darker: #312e81;
            --secondary: #7c3aed;
            --accent: #a78bfa;
            --light: #f9fafb;
            --dark: #0f172a;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow: 0 8px 16px rgba(0,0,0,0.1);
            --shadow-lg: 0 20px 25px rgba(0,0,0,0.15);
            --border-radius: 16px;
            --transition: all 0.4s cubic-bezier(0.22, 0.61, 0.36, 1);
            --gradient-primary: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .dark-mode {
            --primary: #818cf8;
            --primary-dark: #6366f1;
            --primary-darker: #4f46e5;
            --secondary: #a78bfa;
            --accent: #c4b5fd;
            --light: #0f172a;
            --dark: #f1f5f9;
            --gray: #94a3b8;
            --light-gray: #334155;
            --card-bg: #1e293b;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.2);
            --shadow: 0 8px 16px rgba(0,0,0,0.3);
            --shadow-lg: 0 20px 25px rgba(0,0,0,0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--light);
            color: var(--text-primary);
            transition: var(--transition);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: var(--card-bg);
            padding: 1.25rem 2rem;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: var(--transition);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .dark-mode .navbar {
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            color: var(--primary);
            font-size: 1.625rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        .dark-mode .logo {
            color: var(--primary);
        }

        .logo i {
            font-size: 1.75rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            flex: 1;
        }

        .header-section {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header-section h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
        }

        .form-container {
            background: var(--card-bg);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            max-width: 700px;
            margin: 0 auto;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .dark-mode .form-container {
            border: 1px solid rgba(255,255,255,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.1rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1.125rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 1.05rem;
            transition: var(--transition);
            background: transparent;
            color: var(--text-primary);
            font-weight: 500;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.2);
        }

        .btn {
            background: var(--gradient-primary);
            color: white;
            padding: 1.125rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.875rem;
            box-shadow: var(--shadow);
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 56, 202, 0.3);
        }

        .alert {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .alert.success {
            background: #f0fdf4;
            color: #065f46;
            border: 1px solid #bbf7d0;
        }

        .alert.error {
            background: #fef2f2;
            color: #7f1d1d;
            border: 1px solid #fecaca;
        }

        .dark-mode .alert.success {
            background: #064e3b;
            color: #bbf7d0;
            border: 1px solid #0d9488;
        }

        .dark-mode .alert.error {
            background: #7f1d1d;
            color: #fecaca;
            border: 1px solid #991b1b;
        }

        .logout-btn {
            background: #ef4444;
            padding: 0.75rem 1.5rem;
            margin-top: 1rem;
            text-decoration: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .user-info {
            text-align: center;
            margin-bottom: 2rem;
        }

        .user-info h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            
            .header-section h1 {
                font-size: 2rem;
            }
            
            .form-container {
                padding: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/student/complaint_form.php" class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>SMK 3 Perguruan Cikini</span>
            </a>
            <div style="color: var(--text-primary); font-weight: 600;">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1>Form Pengaduan Aspirasi</h1>
            <p>Isi form berikut dengan lengkap dan akurat untuk menyampaikan aspirasi atau pengaduan Anda.</p>
        </div>
        
        <?php if (isset($error)): ?>
        <div class="alert error">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
        <div class="alert success">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <div class="form-container">
            <div class="user-info">
                <h2>Selamat datang, <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>!</h2>
                <p>NIS: <?php echo htmlspecialchars($_SESSION['nis']); ?></p>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="kelas"><i class="fas fa-graduation-cap"></i> Kelas</label>
                    <select id="kelas" name="kelas" required>
                        <option value="">Pilih Kelas</option>
                        <option value="DKV">DKV</option>
                        <option value="TKJ">TKJ</option>
                        <option value="MP">MP</option>
                        <option value="RPL">RPL</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jenis"><i class="fas fa-tags"></i> Jenis Pengaduan</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis Pengaduan</option>
                        <option value="aspirasi">Aspirasi</option>
                        <option value="keluhan">Keluhan</option>
                        <option value="saran">Saran</option>
                        <option value="penghargaan">Penghargaan</option>
                        <option value="keluhan_fasilitas">Keluhan Fasilitas</option>
                        <option value="keluhan_akademik">Keluhan Akademik</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="judul"><i class="fas fa-heading"></i> Judul Pengaduan</label>
                    <input type="text" id="judul" name="judul" placeholder="Judul singkat yang menggambarkan pengaduan Anda" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi"><i class="fas fa-align-left"></i> Deskripsi Lengkap</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6" placeholder="Jelaskan secara detail pengaduan atau aspirasi Anda. Sertakan informasi penting seperti waktu, tempat, dan pihak terkait." required></textarea>
                </div>
                <div class="form-group">
                    <label for="file"><i class="fas fa-paperclip"></i> Lampiran (Opsional)</label>
                    <input type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">Ukuran maksimal: 5MB. Format yang didukung: JPG, PNG, PDF, DOC, DOCX</p>
                </div>
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Kirim Pengaduan
                </button>
                <a href="/auth/logout.php" class="logout-btn" style="width: 100%; display: inline-flex; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </form>
        </div>
    </div>
</body>
</html>