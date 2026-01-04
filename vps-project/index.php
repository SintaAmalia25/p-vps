
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Layanan dan Pengaduan Aspirasi - SMK 3 Perguruan Cikini</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar" id="navbar">
        <div class="navbar-content">
            <a href="#beranda" class="logo" onclick="showSection('beranda')">
                <i class="fas fa-graduation-cap"></i>
                <span>SMK 3 Perguruan Cikini</span>
            </a>
            <div class="nav-links">
                <a href="#beranda" class="active" onclick="showSection('beranda')"><i class="fas fa-home"></i> Beranda</a>
                <a href="#alur" onclick="showSection('alur')"><i class="fas fa-exchange-alt"></i> Alur Pengaduan</a>
                <a href="#kontak" onclick="showSection('kontak')"><i class="fas fa-phone"></i> Kontak</a>
                <a href="#tentang" onclick="showSection('tentang')"><i class="fas fa-info-circle"></i> Tentang Kami</a>
                <a href="#login" onclick="showSection('login')"><i class="fas fa-sign-in-alt"></i> Login</a>
                <button class="theme-toggle" onclick="toggleTheme()">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>
    </nav>

    <main>
        <!-- Beranda Section -->
        <section id="beranda" class="section active">
            <div class="container">
                <div class="hero">
                    <div class="hero-content scroll-animation">
                        <h1>Sistem Layanan dan Pengaduan Aspirasi</h1>
                        <p>Platform digital inovatif untuk menyampaikan aspirasi, saran, dan pengaduan secara efektif dan efisien. Setiap suara siswa SMK 3 Perguruan Cikini didengarkan, dihargai, dan ditindaklanjuti dengan serius.</p>
                        <button class="btn pulse" onclick="showSection('alur')">
                            <i class="fas fa-arrow-right"></i> Mulai Pengaduan
                        </button>
                    </div>
                    <div class="hero-image scroll-animation">
                        <img src="https://placehold.co/600x450/4338ca/ffffff?text=Suara+Siswa+Didengarkan" alt="Aspirasi Siswa" class="floating">
                    </div>
                </div>
            </div>
        </section>

        <!-- Alur Pengaduan Section -->
        <section id="alur" class="section">
            <div class="container">
                <div class="section-header">
                    <h1>Alur Pengaduan Aspirasi</h1>
                    <p>Ikuti langkah-langkah berikut untuk menyampaikan aspirasi atau pengaduan Anda melalui sistem kami.</p>
                </div>
                <div class="flow">
                    <div class="flow-steps">
                        <div class="steps-container">
                            <div class="step scroll-animation">
                                <div class="step-header">
                                    <div class="step-number">1</div>
                                    <h3>Login Terlebih Dahulu</h3>
                                </div>
                                <p>Masuk ke akun Anda untuk mengakses form pengaduan. Jika belum memiliki akun, silakan registrasi terlebih dahulu melalui bagian login.</p>
                            </div>
                            <div class="step scroll-animation">
                                <div class="step-header">
                                    <div class="step-number">2</div>
                                    <h3>Isi Form Pengaduan</h3>
                                </div>
                                <p>Lengkapi form dengan informasi yang akurat dan jelas. Sertakan bukti pendukung seperti foto atau dokumen jika diperlukan untuk memperkuat pengaduan Anda.</p>
                            </div>
                            <div class="step scroll-animation">
                                <div class="step-header">
                                    <div class="step-number">3</div>
                                    <h3>Kirim Pengaduan</h3>
                                </div>
                                <p>Klik tombol kirim dan tunggu verifikasi dari admin. Anda akan menerima notifikasi status pengaduan melalui email atau dashboard akun Anda.</p>
                            </div>
                            <div class="step scroll-animation">
                                <div class="step-header">
                                    <div class="step-number">4</div>
                                    <h3>Tindak Lanjut & Respon</h3>
                                </div>
                                <p>Pengaduan Anda akan ditinjau oleh tim terkait dan ditindaklanjuti sesuai prosedur. Anda dapat melacak status pengaduan secara real-time melalui dashboard.</p>
                            </div>
                        </div>
                        <div class="text-center" style="margin-top: 2.5rem;">
                            <button class="btn btn-secondary" onclick="showSection('login')">
                                <i class="fas fa-sign-in-alt"></i> Masuk untuk Mengisi Form
                            </button>
                        </div>
                    </div>
                    <div class="flow-image scroll-animation">
                        <img src="https://placehold.co/550x450/7c3aed/ffffff?text=Alur+Pengaduan+Interaktif" alt="Alur Pengaduan">
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak Section -->
        <section id="kontak" class="section">
            <div class="container">
                <div class="section-header">
                    <h1>Kontak Kami</h1>
                    <p>Hubungi kami melalui berbagai channel komunikasi berikut untuk informasi lebih lanjut atau bantuan teknis.</p>
                </div>
                <div class="contact-grid">
                    <div class="contact-card scroll-animation">
                        <i class="fas fa-phone-volume"></i>
                        <h3>Telepon</h3>
                        <p><strong>(021) 390-3456</strong><br>Senin - Jumat: 08:00 - 16:00 WIB</p>
                    </div>
                    <div class="contact-card scroll-animation">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p><strong>info@smk3pc.sch.id</strong><br>aspirasi@smk3pc.sch.id</p>
                    </div>
                    <div class="contact-card scroll-animation">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Alamat</h3>
                        <p><strong>Jl. Cikini Raya No. 3<br>Jakarta Pusat 10330</strong></p>
                    </div>
                    <div class="contact-card scroll-animation">
                        <i class="fas fa-building"></i>
                        <h3>Kantor Sekolah</h3>
                        <p><strong>Blok C, Lantai 2<br>Bagian Administrasi Siswa</strong></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tentang Kami Section -->
        <section id="tentang" class="section">
            <div class="container">
                <div class="section-header">
                    <h1>Tentang Kami</h1>
                    <p>SMK 3 Perguruan Cikini berkomitmen untuk menciptakan lingkungan pendidikan yang responsif dan partisipatif.</p>
                </div>
                <div class="about-content">
                    <div class="about-image scroll-animation">
                        <img src="https://placehold.co/600x450/4338ca/ffffff?text=SMK+3+Perguruan+Cikini" alt="SMK 3 Perguruan Cikini">
                    </div>
                    <div class="about-text scroll-animation">
                        <p>SMK 3 Perguruan Cikini adalah sekolah menengah kejuruan yang berkomitmen untuk memberikan pendidikan berkualitas tinggi dan menciptakan lingkungan belajar yang kondusif. Kami percaya bahwa keterlibatan aktif siswa dalam pengambilan keputusan sekolah sangat penting untuk menciptakan komunitas pendidikan yang sehat dan produktif.</p>
                        <p>Sistem layanan dan pengaduan aspirasi ini dibangun sebagai wujud komitmen kami untuk mendengarkan, menghargai, dan merespons setiap suara dari warga sekolah. Platform ini memungkinkan komunikasi dua arah yang transparan, akuntabel, dan efektif antara siswa dengan pihak sekolah.</p>
                        <div class="stats">
                            <div class="stat-card">
                                <div class="number">650+</div>
                                <div class="label">Siswa Aktif</div>
                            </div>
                            <div class="stat-card">
                                <div class="number">35+</div>
                                <div class="label">Guru & Staf</div>
                            </div>
                            <div class="stat-card">
                                <div class="number">18+</div>
                                <div class="label">Tahun Berdiri</div>
                            </div>
                            <div class="stat-card">
                                <div class="number">98%</div>
                                <div class="label">Tingkat Respon</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Login Section -->
        <section id="login" class="section">
            <div class="container">
                <div class="section-header">
                    <h1>Login Siswa</h1>
                    <p>Masuk ke akun Anda untuk mengakses form pengaduan dan dashboard aspirasi.</p>
                </div>
                <div class="login-form scroll-animation">
                    <h2>Masuk ke Akun Anda</h2>
                    <form id="loginForm">
                        <div class="form-group">
                            <label for="username"><i class="fas fa-user"></i> Username / NIS</label>
                            <input type="text" id="username" placeholder="Masukkan username atau NIS Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="password"><i class="fas fa-lock"></i> Password</label>
                            <input type="password" id="password" placeholder="Masukkan password Anda" required>
                        </div>
                        <button type="submit" class="btn" style="width: 100%;">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <p>Belum punya akun? <a href="#" style="color: var(--primary); font-weight: 700; text-decoration: none;">Daftar di sini</a></p>
                        <p style="margin-top: 0.75rem;"><a href="#" style="color: var(--secondary); font-weight: 600; text-decoration: none;">Lupa password?</a></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form Pengaduan (Hidden until login) -->
        <section id="form-pengaduan" class="section">
            <div class="container">
                <div class="section-header">
                    <h1>Form Pengaduan Aspirasi</h1>
                    <p>Isi form berikut dengan lengkap dan akurat untuk menyampaikan aspirasi atau pengaduan Anda.</p>
                </div>
                <div class="form-container scroll-animation">
                    <form id="pengaduanForm">
                        <div class="form-group">
                            <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" id="nama" placeholder="Nama lengkap Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="kelas"><i class="fas fa-graduation-cap"></i> Kelas</label>
                            <select id="kelas" required>
                                <option value="">Pilih Kelas</option>
                                <option value="DKV">DKV</option>
                                <option value="TKJ">TKJ</option>
                                <option value="MP">MP</option>
                                <option value="RPL">RPL</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jenis"><i class="fas fa-tags"></i> Jenis Pengaduan</label>
                            <select id="jenis" required>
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
                            <input type="text" id="judul" placeholder="Judul singkat yang menggambarkan pengaduan Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="deskripsi"><i class="fas fa-align-left"></i> Deskripsi Lengkap</label>
                            <textarea id="deskripsi" rows="6" placeholder="Jelaskan secara detail pengaduan atau aspirasi Anda. Sertakan informasi penting seperti waktu, tempat, dan pihak terkait." required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="file"><i class="fas fa-paperclip"></i> Lampiran (Opsional)</label>
                            <input type="file" id="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">Ukuran maksimal: 5MB. Format yang didukung: JPG, PNG, PDF, DOC, DOCX</p>
                        </div>
                        <button type="submit" class="btn" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i> Kirim Pengaduan
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>

