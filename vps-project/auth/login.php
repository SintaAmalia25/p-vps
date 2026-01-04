<?php
require_once 'includes/auth.php';
redirect_if_logged_in();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi';
    } else {
        require_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, username, password, name, role FROM users WHERE username = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            }
        }
        $error = 'Username atau password salah';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan Aspirasi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4338ca;
            --primary-dark: #3730a3;
            --secondary: #7c3aed;
            --light: #f9fafb;
            --dark: #0f172a;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --shadow: 0 8px 16px rgba(0,0,0,0.1);
            --border-radius: 16px;
            --gradient-primary: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .auth-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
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

        .auth-form { flex: 1; padding: 3rem 2.5rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.75rem; font-weight: 600; }
        .form-group input { width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; }
        .btn { background: var(--gradient-primary); color: white; padding: 1rem; border: none; border-radius: 50px; width: 100%; font-weight: 700; cursor: pointer; }
        
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; }
        .alert.error { background: #fef2f2; color: #7f1d1d; border: 1px solid #fecaca; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-image">
            <h1 style="font-size: 2rem; margin-bottom: 1rem; font-weight: 800;">Sistem Pengaduan Aspirasi</h1>
            <p>SMK 3 Perguruan Cikini</p>
            <!-- <div style="margin-top: 2rem; background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px; font-size: 0.9rem;">
                <p><i class="fas fa-info-circle"></i> Admin: username "admin", password "password"</p>
            </div> -->
        </div>
        
        <div class="auth-form">
            <h2 style="font-size: 1.8rem; margin-bottom: 1.5rem; color: var(--primary);">Login Siswa</h2>
            
            <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username / NIS</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem;">
                <p>Belum punya akun? <a href="register.php" style="color: var(--primary); font-weight: 600;">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>