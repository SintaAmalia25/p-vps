        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            const themeIcon = document.querySelector('.theme-toggle i');
            if (document.body.classList.contains('dark-mode')) {
                themeIcon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }

        // Check saved theme preference
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
            document.querySelector('.theme-toggle i').className = 'fas fa-sun';
        }

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Section Navigation
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update active nav link
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.classList.remove('active');
            });
            
            // Find and activate the corresponding nav link
            document.querySelectorAll('.nav-links a').forEach(link => {
                if (link.getAttribute('onclick') === `showSection('${sectionId}')`) {
                    link.classList.add('active');
                }
            });
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Form Submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Simulate login
            const username = document.getElementById('username').value;
            alert(`Login berhasil! Selamat datang, ${username}!`);
            showSection('form-pengaduan');
        });

        document.getElementById('pengaduanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Pengaduan berhasil dikirim! Terima kasih atas aspirasi Anda. Kami akan segera menindaklanjuti pengaduan ini.');
            this.reset();
        });

        // Scroll Animation
        function checkScroll() {
            const elements = document.querySelectorAll('.scroll-animation');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 200;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        }

        // Initialize scroll animation
        window.addEventListener('scroll', checkScroll);
        window.addEventListener('load', checkScroll);
        window.addEventListener('resize', checkScroll);

        // Add delay to scroll animations for better effect
        document.querySelectorAll('.scroll-animation').forEach((element, index) => {
            element.style.transitionDelay = `${index * 0.15}s`;
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkScroll();
        });


const menuToggle = document.getElementById('mobile-menu');
const navLinks = document.getElementById('navLinks');

menuToggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    
    if(navLinks.classList.contains('active')) {
        navLinks.style.display = 'flex';
        navLinks.style.flexDirection = 'column';
        navLinks.style.position = 'absolute';
        navLinks.style.top = '80px';
        navLinks.style.left = '0';
        navLinks.style.width = '100%';
        navLinks.style.background = 'white';
        navLinks.style.padding = '20px';
    } else {
        navLinks.style.display = 'none';
    }
});


const tabs = document.querySelectorAll('.tab-btn');
const formHeader = document.querySelector('.form-header');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        
        tabs.forEach(t => t.classList.remove('active'));
        
        tab.classList.add('active');
        
        
        if(tab.dataset.target === 'aspirasi') {
            document.documentElement.style.setProperty('--primary', '#10b981'); 
        } else {
            document.documentElement.style.setProperty('--primary', '#2563eb'); 
        }
    });
});


const form = document.getElementById('complaintForm');

form.addEventListener('submit', (e) => {
    e.preventDefault();
    
    
    const judul = document.getElementById('judul').value;
    
    
    const btn = document.querySelector('.btn-submit');
    const originalText = btn.innerText;
    btn.innerText = "Mengirim...";
    btn.disabled = true;

    
    setTimeout(() => {
        alert(`Terima kasih! Laporan "${judul}" telah berhasil dikirim ke sistem.`);
        btn.innerText = originalText;
        btn.disabled = false;
        form.reset();
    }, 2000);
});


window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
   
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});