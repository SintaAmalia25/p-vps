<?php
require_once '../includes/auth.php';
redirect_if_logged_in();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $nis = $_POST['nis'] ?? '';
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($nis) || empty($name) || empty($password)) {
        $error = 'Semua field harus diisi';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } else {
        require_once '../config/database.php';
        

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR nis = ?");
        $stmt->execute([$username, $nis]);
        if ($stmt->fetch()) {
            $error = 'Username atau NIS sudah digunakan';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            

            $stmt = $pdo->prepare("INSERT INTO users (username, password, name, nis, role) VALUES (?, ?, ?, ?, 'student')");
            if ($stmt->execute([$username, $hashed_password, $name, $nis])) {
                $success = 'Registrasi berhasil! Silakan login dengan akun Anda.';
            } else {
                $error = 'Terjadi kesalahan saat registrasi';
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
    <title>Registrasi - Sistem Pengaduan Aspirasi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS yang sama seperti login.php */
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
            justify-content: center;
            align-items: center;
            padding: 2rem;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }

        .dark-mode body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .auth-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .auth-image {
            flex: 1;
            background: var(--gradient-primary);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .auth-image h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
        }

        .auth-image p {
            font-size: 1.1rem;
            max-width: 300px;
            line-height: 1.6;
        }

        .auth-form {
            flex: 1;
            padding: 3rem 2.5rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
        }

        .form-header p {
            color: var(--text-secondary);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.05rem;
        }

        .form-group input {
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

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.2);
        }

        .btn {
            background: var(--gradient-primary);
            color: white;
            padding: 1.125rem;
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
            width: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 56, 202, 0.3);
        }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
        }

        .form-footer a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .alert.error {
            background: #fef2f2;
            color: #7f1d1d;
            border: 1px solid #fecaca;
        }

        .alert.success {
            background: #f0fdf4;
            color: #065f46;
            border: 1px solid #bbf7d0;
        }

        .dark-mode .alert.error {
            background: #7f1d1d;
            color: #fecaca;
            border: 1px solid #991b1b;
        }

        .dark-mode .alert.success {
            background: #064e3b;
            color: #bbf7d0;
            border: 1px solid #0d9488;
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-image {
                padding: 2rem 1rem;
            }
            
            .auth-form {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-image">
            <h1>Sistem Layanan dan Pengaduan Aspirasi</h1>
            <p>Platform digital inovatif untuk menyampaikan aspirasi, saran, dan pengaduan secara efektif dan efisien.</p>
            <div style="margin-top: 2rem; font-size: 0.9rem; background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px;">
                <p><i class="fas fa-info-circle"></i> Admin login: username "admin", password "admin123"</p>
            </div>
        </div>
        
        <div class="auth-form">
            <div class="form-header">
                <h2>Registrasi Siswa</h2>
                <p>Buat akun baru untuk mengakses sistem pengaduan</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert error">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert success">
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>
                
            <form method="POST">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" placeholder="Buat username unik" required>
                </div>
                <div class="form-group">
                    <label for="nis"><i class="fas fa-id-card"></i> NIS</label>
                    <input type="text" id="nis" name="nis" placeholder="Masukkan NIS Anda" required>
                </div>
                <div class="form-group">
                    <label for="name"><i class="fas fa-user-tag"></i> Nama Lengkap</label>
                    <input type="text" id="name" name="name" placeholder="Nama lengkap Anda" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" placeholder="Buat password yang kuat" required>
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>
            
            <div class="form-footer">
                <p>Sudah punya akun? <a href="vps-project/auth/login.php">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>