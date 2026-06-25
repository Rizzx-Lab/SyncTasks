<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SyncTasks - Kelola Tugas Kelompok dengan Mudah</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ikon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { scroll-behavior: smooth; }

        /* Navbar scroll effect */
        .navbar {
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .navbar.scrolled .nav-link {
            color: #4b5563;
        }
        .navbar.scrolled .nav-link:hover {
            color: #4f46e5;
        }
        .navbar.scrolled .navbar-brand {
            color: #1f2937;
        }

        /* Hero gradient animation */
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .hero-gradient {
            background: linear-gradient(-45deg, #4f46e5, #7c3aed, #6366f1, #8b5cf6);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        .float-delay-1 { animation-delay: 0s; }
        .float-delay-2 { animation-delay: 2s; }
        .float-delay-3 { animation-delay: 4s; }

        /* Scroll reveal animations */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Card hover effects */
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
            border-color: #8b5cf6;
        }

        /* Button hover effects */
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.4);
            transition: all 0.3s ease;
        }
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-2px);
        }

        .btn-outline-dark {
            border: 2px solid #4f46e5;
            color: #4f46e5;
            transition: all 0.3s ease;
        }
        .btn-outline-dark:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
        }

        /* Step connector line */
        .step-connector {
            position: absolute;
            left: 24px;
            top: 60px;
            bottom: -40px;
            width: 2px;
            background: linear-gradient(to bottom, #4f46e5, #7c3aed);
        }

        /* CTA section gradient */
        .cta-gradient {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        /* Badge gradient */
        .badge-gradient {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        /* Task card mockup */
        .task-card {
            transition: all 0.3s ease;
        }
        .task-card:hover {
            transform: scale(1.05) rotate(1deg);
        }

        /* Progress bar animation */
        @keyframes progressFill {
            from { width: 0; }
        }
        .progress-animate {
            animation: progressFill 1s ease-out forwards;
        }

        /* Stagger delays */
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
        .stagger-5 { transition-delay: 0.5s; }
        .stagger-6 { transition-delay: 0.6s; }

        /* Feature card left border accent */
        .feature-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .feature-card:hover {
            border-left-color: #4f46e5;
            transform: scale(1.02);
        }
    </style>
</head>
<body class="font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="navbar fixed top-0 left-0 right-0 z-50 bg-transparent">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <span class="navbar-brand text-white font-bold text-xl tracking-tight transition-colors duration-300">SyncTask</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}"
                   class="nav-link px-5 py-2 text-sm font-semibold text-white hover:text-white/70 transition-all duration-300">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="btn-primary px-5 py-2 text-sm font-semibold text-white rounded-lg">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">
        {{-- Floating decorative elements --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-20 h-20 border-2 border-white/10 rounded-full float-animation float-delay-1"></div>
            <div class="absolute top-40 right-20 w-32 h-32 border-2 border-white/10 rounded-full float-animation float-delay-2"></div>
            <div class="absolute bottom-32 left-1/4 w-16 h-16 bg-white/5 rounded-2xl rotate-12 float-animation float-delay-3"></div>
            <div class="absolute bottom-20 right-10 w-24 h-24 border border-white/10 rounded-full float-animation float-delay-1"></div>
            <div class="absolute top-1/3 right-1/3 w-12 h-12 bg-purple-400/20 rounded-full float-animation float-delay-2"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-32 grid lg:grid-cols-2 gap-12 items-center relative z-10 w-full">
            {{-- Left content --}}
            <div class="text-white">
                <span class="inline-block bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase mb-6">
                    Platform Kolaborasi Tugas Kelompok
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Koordinasi Tugas Kelompok
                    <span class="block mt-2">Jadi Lebih <span class="text-cyan-300">Mudah</span></span>
                </h1>
                <p class="text-white/80 text-lg mb-8 max-w-lg leading-relaxed">
                    SyncTasks membantu kelompokmu membagi tugas, memantau progress, dan memastikan semua pekerjaan selesai tepat waktu.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-8 py-3.5 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline px-8 py-3.5 rounded-xl font-semibold text-white">
                        Masuk ke Akun
                    </a>
                </div>
            </div>

            {{-- Right: Task board mockup --}}
            <div class="hidden lg:block relative">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 float-animation">
                    {{-- Mini task board --}}
                    <div class="bg-white rounded-xl p-4 shadow-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800">Project Dashboard</h3>
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Aktif</span>
                        </div>

                        {{-- Task items --}}
                        <div class="space-y-3">
                            <div class="task-card bg-gray-50 rounded-lg p-3 border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-sm text-gray-800">Desain UI Mockup</span>
                                    <span class="bg-indigo-100 text-indigo-600 text-xs px-2 py-0.5 rounded">Todo</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-indigo-500 rounded-full progress-animate" style="width: 75%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">75%</span>
                                </div>
                            </div>

                            <div class="task-card bg-gray-50 rounded-lg p-3 border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-sm text-gray-800">Backend API</span>
                                    <span class="bg-amber-100 text-amber-600 text-xs px-2 py-0.5 rounded">On Progress</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-amber-500 rounded-full progress-animate" style="width: 45%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">45%</span>
                                </div>
                            </div>

                            <div class="task-card bg-gray-50 rounded-lg p-3 border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-sm text-gray-800">Testing Unit</span>
                                    <span class="bg-green-100 text-green-600 text-xs px-2 py-0.5 rounded">Done</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-green-500 rounded-full progress-animate" style="width: 100%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">100%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MASALAH --}}
    <section class="py-24 bg-gray-50" id="problems">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Masalah yang Sering Terjadi</h2>
                <p class="text-gray-500">Familiar dengan situasi ini?</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 reveal stagger-1">
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Tidak tahu siapa mengerjakan apa</h3>
                    <p class="text-gray-500 leading-relaxed">Pembagian tugas tidak jelas, akhirnya ada yang tumpang tindih atau tidak dikerjakan.</p>
                </div>

                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 reveal stagger-2">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Susah pantau progress anggota</h3>
                    <p class="text-gray-500 leading-relaxed">Ketua harus tanya satu per satu lewat chat untuk tahu sudah sejauh mana tugasnya.</p>
                </div>

                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 reveal stagger-3">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Deadline terlewat tanpa disadari</h3>
                    <p class="text-gray-500 leading-relaxed">Tidak ada yang memantau deadline, tugas baru diingat saat sudah terlambat.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section class="py-24 bg-white" id="features">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Fitur SyncTasks</h2>
                <p class="text-gray-500">Semua yang kamu butuhkan untuk koordinasi kelompok</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-1">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">1</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Buat & Kelola Kelompok</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Buat kelompok dan undang anggota dengan kode unik. Satu akun bisa masuk ke banyak kelompok sekaligus.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-2">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">2</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Assign Tugas ke Anggota</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Ketua bisa langsung assign tugas ke anggota tertentu lengkap dengan deadline dan deskripsi.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-3">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">3</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Pantau Status Tugas</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Anggota update status tugasnya sendiri. Ketua bisa lihat semua progress secara langsung.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-4">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">4</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Peran yang Jelas</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Ketua punya kontrol penuh, anggota fokus ke tugasnya. Tidak ada yang bisa ubah tugas orang lain.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-5">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">5</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Upload File Tugas</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Anggota bisa upload file hasil tugasnya. Ketua bisa download dan review langsung dari dashboard.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card bg-white rounded-xl p-6 border border-gray-100 reveal stagger-6">
                    <div class="flex gap-4">
                        <div class="badge-gradient w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 text-white font-bold text-sm">6</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Catatan per Tugas</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Anggota bisa tambahkan catatan pada setiap tugas untuk memberikan konteks tambahan ke ketua.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="py-24 bg-gray-50" id="how-to">
        <div class="max-w-3xl mx-auto px-6">
            <div class="text-center mb-16 reveal">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Cara Pakai SyncTasks</h2>
                <p class="text-gray-500">Mulai dalam 3 langkah mudah</p>
            </div>

            <div class="relative">
                {{-- Connecting line --}}
                <div class="absolute left-6 top-20 bottom-20 w-0.5 bg-gradient-to-b from-indigo-500 to-purple-600 hidden md:block"></div>

                <div class="space-y-12">
                    <div class="reveal flex gap-6">
                        <div class="badge-gradient w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold z-10">1</div>
                        <div class="bg-white rounded-xl p-6 border border-gray-100 flex-1">
                            <h3 class="font-bold text-gray-900 mb-2">Daftar & Buat Kelompok</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Buat akun gratis, lalu buat kelompok baru. Kamu otomatis jadi ketua dan mendapat kode unik kelompok.</p>
                        </div>
                    </div>

                    <div class="reveal flex gap-6">
                        <div class="badge-gradient w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold z-10">2</div>
                        <div class="bg-white rounded-xl p-6 border border-gray-100 flex-1">
                            <h3 class="font-bold text-gray-900 mb-2">Undang Anggota</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Share kode unik ke anggota kelompokmu. Mereka daftar akun lalu masukkan kode untuk bergabung.</p>
                        </div>
                    </div>

                    <div class="reveal flex gap-6">
                        <div class="badge-gradient w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold z-10">3</div>
                        <div class="bg-white rounded-xl p-6 border border-gray-100 flex-1">
                            <h3 class="font-bold text-gray-900 mb-2">Assign, Upload & Pantau</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Assign tugas ke anggota. Anggota kerjakan dan upload hasilnya. Ketua pantau semua progress dari dashboard.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-24">
        <div class="max-w-3xl mx-auto px-6">
            <div class="cta-gradient rounded-3xl p-12 md:p-16 text-center text-white reveal">
                <img src="{{ asset('images/ikon.png') }}" alt="SyncTasks" class="h-16 mx-auto mb-6">
                <h2 class="text-3xl font-bold mb-4">Siap Coba SyncTasks?</h2>
                <p class="text-white/80 mb-8 max-w-md mx-auto">Gratis, mudah dipakai, dan langsung bisa digunakan bersama kelompokmu.</p>
                <a href="{{ route('register') }}"
                   class="inline-block bg-white text-indigo-600 px-10 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gradient-to-r from-indigo-900 to-purple-900 py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-white/60 text-sm">
                &copy; {{ date('Y') }} SyncTasks. Dibuat untuk memudahkan koordinasi tugas kelompok.
            </p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll reveal with IntersectionObserver
        const revealElements = document.querySelectorAll('.reveal');

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>