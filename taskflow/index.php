<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Kelola Tugas dengan Mudah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .bg-animation .circle {
            position: absolute;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 500px;
            height: 500px;
            bottom: -200px;
            left: -200px;
            animation-delay: 5s;
        }

        .circle-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 10s;
        }

        .circle-4 {
            width: 150px;
            height: 150px;
            bottom: 20%;
            right: 10%;
            animation-delay: 15s;
        }

        .circle-5 {
            width: 250px;
            height: 250px;
            top: 20%;
            left: -100px;
            animation-delay: 8s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        /* Container */
        .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Header / Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 60px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            backdrop-filter: blur(10px);
        }

        .logo h1 {
            font-size: 28px;
            color: white;
            font-weight: 700;
        }

        .logo span {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
            display: block;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: white;
        }

        .btn-login-nav {
            background: rgba(255,255,255,0.2);
            padding: 10px 24px;
            border-radius: 30px;
            backdrop-filter: blur(10px);
        }

        .btn-login-nav:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Hero Section */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            margin-bottom: 80px;
        }

        .hero-content {
            animation: fadeInLeft 0.8s ease;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 13px;
            color: white;
            margin-bottom: 24px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .hero-content h1 {
            font-size: 56px;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 24px;
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 12px 30px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: white;
        }

        .hero-image {
            animation: fadeInRight 0.8s ease;
            text-align: center;
        }

        .hero-image .mockup {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            padding: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .mockup-header {
            display: flex;
            gap: 8px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .mockup-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ef4444;
        }

        .mockup-dot:nth-child(2) { background: #f59e0b; }
        .mockup-dot:nth-child(3) { background: #10b981; }

        .mockup-task {
            background: rgba(255,255,255,0.08);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mockup-task span {
            color: white;
            font-size: 14px;
        }

        .mockup-badge {
            background: rgba(255,255,255,0.2);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        /* Features Section */
        .features {
            margin: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 36px;
            color: white;
            margin-bottom: 16px;
        }

        .section-title p {
            color: rgba(255,255,255,0.7);
            font-size: 18px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 32px 24px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.2);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        .feature-card h3 {
            font-size: 20px;
            color: white;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: rgba(255,255,255,0.7);
            line-height: 1.5;
        }

        /* Stats Section */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin: 80px 0;
            text-align: center;
        }

        .stat-item {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px 20px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #fbbf24;
            margin-bottom: 8px;
        }

        .stat-label {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }

        /* CTA Section */
        .cta-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            padding: 60px;
            text-align: center;
            margin: 60px 0;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .cta-section h2 {
            font-size: 32px;
            color: white;
            margin-bottom: 16px;
        }

        .cta-section p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 32px;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 40px 0 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 60px;
        }

        .footer p {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        /* Animations */
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 968px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero-content h1 {
                font-size: 42px;
            }
            .hero-buttons {
                justify-content: center;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .features-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 568px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .stats {
                grid-template-columns: 1fr;
            }
            .cta-section {
                padding: 40px 20px;
            }
            .hero-content h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
        <div class="circle circle-4"></div>
        <div class="circle circle-5"></div>
    </div>

    <div class="container">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="logo">
                <div class="logo-icon">✅</div>
                <div>
                    <h1>TaskFlow</h1>
                    <span>Smart Todo List</span>
                </div>
            </div>
            <div class="nav-links">
                <a href="#home">Beranda</a>
                <a href="#features">Fitur</a>
                <a href="personal/" class="btn-login-nav">Personal Todo</a>
                <a href="group/" class="btn-login-nav">Group Todo →</a>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="hero-content">
                <div class="hero-badge">
                    ✨ Platform Kolaborasi Tim Terbaik
                </div>
                <h1>
                    Kelola Tugas <br>
                    <span>Lebih Mudah & Efisien</span>
                </h1>
                <p>
                    TaskFlow membantu Anda dan tim mengatur tugas, melacak progress, 
                    dan meningkatkan produktivitas dengan antarmuka yang modern dan intuitif.
                </p>
                <div class="hero-buttons">
                    <a href="personal/" class="btn-primary">
                        📝 Mulai Personal → 
                    </a>
                    <a href="group/" class="btn-outline">
                        👥 Mulai Group →
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <div class="mockup">
                    <div class="mockup-header">
                        <div class="mockup-dot"></div>
                        <div class="mockup-dot"></div>
                        <div class="mockup-dot"></div>
                    </div>
                    <div class="mockup-task">
                        <span>📚 Membuat Database</span>
                        <span class="mockup-badge">High</span>
                    </div>
                    <div class="mockup-task">
                        <span>💻 Desain UI/UX</span>
                        <span class="mockup-badge">Medium</span>
                    </div>
                    <div class="mockup-task">
                        <span>🚀 Deploy Aplikasi</span>
                        <span class="mockup-badge">Low</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features" id="features">
            <div class="section-title">
                <h2>Fitur Unggulan</h2>
                <p>Semua yang Anda butuhkan untuk mengelola tugas dengan lebih baik</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Personal Todo</h3>
                    <p>Kelola tugas pribadi dengan deadline, prioritas, dan filter pencarian yang mudah.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Group Collaboration</h3>
                    <p>Bekerja sama dengan tim, bagikan tugas, dan lacak progress bersama.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h3>Approval System</h3>
                    <p>Leader dapat menyetujui atau menolak tugas member dengan mudah.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔔</div>
                    <h3>Real-time Notifikasi</h3>
                    <p>Dapatkan notifikasi langsung saat tugas selesai atau ada perubahan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Statistik Progress</h3>
                    <p>Pantau perkembangan tugas dengan statistik yang informatif.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3>Aman & Terpercaya</h3>
                    <p>Data Anda dilindungi dengan sistem keamanan terbaik.</p>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Pengguna Aktif</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">1000+</div>
                <div class="stat-label">Tugas Terselesaikan</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Group Terbentuk</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Dukungan Online</div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta-section">
            <h2>Siap Meningkatkan Produktivitas?</h2>
            <p>Mulai gunakan TaskFlow sekarang dan rasakan kemudahan mengelola tugas.</p>
            <div class="cta-buttons">
                <a href="personal/" class="btn-primary">🚀 Mulai Personal</a>
                <a href="group/" class="btn-outline">👥 Buat Group</a>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-links">
                <a href="#">Tentang Kami</a>
                <a href="#">Fitur</a>
                <a href="#">Blog</a>
                <a href="#">Bantuan</a>
                <a href="#">Kebijakan Privasi</a>
            </div>
            <p>&copy; 2024 TaskFlow - Smart Todo List & Team Collaboration. All rights reserved.</p>
        </footer>
    </div>

    <!-- Smooth Scroll -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Intersection Observer untuk animasi scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .stat-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>