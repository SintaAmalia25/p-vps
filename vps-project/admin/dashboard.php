<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

$complaints = get_all_complaints($pdo);
$stats = get_complaint_stats($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Pengaduan Aspirasi</title>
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
            min-height: 100vh;
        }

        .dark-mode body {
            background: var(--light);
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
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header-section h1 {
            font-size: 2rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .dark-mode .stat-card {
            border: 1px solid rgba(255,255,255,0.1);
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .stat-card .label {
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .complaints-table {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .dark-mode .complaints-table {
            border: 1px solid rgba(255,255,255,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1.25rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .dark-mode th, .dark-mode td {
            border-bottom: 1px solid var(--light-gray);
        }

        th {
            background: rgba(67, 56, 202, 0.05);
            font-weight: 700;
            color: var(--primary);
        }

        .dark-mode th {
            background: rgba(129, 140, 248, 0.1);
            color: var(--primary);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(67, 56, 202, 0.03);
        }

        .dark-mode tr:hover td {
            background: rgba(129, 140, 248, 0.05);
        }

        .status {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status.processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status.resolved {
            background: #dcfce7;
            color: #166534;
        }

        .dark-mode .status.pending {
            background: #92400e;
            color: #fef3c7;
        }

        .dark-mode .status.processing {
            background: #1e40af;
            color: #dbeafe;
        }

        .dark-mode .status.resolved {
            background: #166534;
            color: #dcfce7;
        }

        .action-btn {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .action-btn:hover {
            background: rgba(67, 56, 202, 0.1);
        }

        .dark-mode .action-btn:hover {
            background: rgba(129, 140, 248, 0.2);
        }

        .file-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .logout-btn {
            background: #ef4444;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            th, td {
                padding: 1rem;
                font-size: 0.9rem;
            }
            
            .complaint-actions {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/admin/dashboard.php" class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>SMK 3 Perguruan Cikini</span>
            </a>
            <div>
                <span style="color: var(--text-primary); font-weight: 600; margin-right: 1rem;"><i class="fas fa-user"></i> Admin</span>
                <a href="/auth/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1>Dashboard Admin</h1>
            <div class="stats-container">
                <div class="stat-card">
                    <div class="number"><?php echo $stats['total']; ?></div>
                    <div class="label">Total Pengaduan</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['pending']; ?></div>
                    <div class="label">Menunggu</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['processing']; ?></div>
                    <div class="label">Diproses</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['resolved']; ?></div>
                    <div class="label">Selesai</div>
                </div>
            </div>
        </div>
        
        <div class="complaints-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Jenis</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($complaints)): ?>
                    <tr>
                        <td colspan="7" class="empty-state">Belum ada pengaduan yang masuk</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($complaints as $complaint): ?>
                    <tr>
                        <td><?php echo $complaint['id']; ?></td>
                        <td>
                            <div><?php echo htmlspecialchars($complaint['student_name']); ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($complaint['nis']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($complaint['kelas']); ?></td>
                        <td><?php echo htmlspecialchars($complaint['jenis']); ?></td>
                        <td>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($complaint['judul']); ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;"><?php echo format_date($complaint['created_at']); ?></div>
                        </td>
                        <td>
                            <span class="status <?php echo $complaint['status']; ?>"><?php echo ucfirst($complaint['status']); ?></span>
                        </td>
                        <td>
                            <div class="complaint-actions">
                                <?php if ($complaint['status'] !== 'processing'): ?>
                                <form method="POST" action="/api/update_status.php" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $complaint['id']; ?>">
                                    <input type="hidden" name="status" value="processing">
                                    <button type="submit" class="action-btn">
                                        <i class="fas fa-cog"></i> Proses
                                    </button>
                                </form>
                                <?php endif; ?>
                                
                                <?php if ($complaint['status'] !== 'resolved'): ?>
                                <form method="POST" action="/api/update_status.php" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $complaint['id']; ?>">
                                    <input type="hidden" name="status" value="resolved">
                                    <button type="submit" class="action-btn">
                                        <i class="fas fa-check"></i> Selesai
                                    </button>
                                </form>
                                <?php endif; ?>
                                
                                <?php if ($complaint['file_path']): ?>
                                <a href="<?php echo htmlspecialchars($complaint['file_path']); ?>" target="_blank" class="file-link">
                                    <i class="fas fa-paperclip"></i> Lampiran
                                </a>
                                <?php else: ?>
                                <span>-</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>