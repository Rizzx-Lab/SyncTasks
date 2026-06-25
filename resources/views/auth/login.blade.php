<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/ikon.png') }}" sizes="32x32">
    <title>SyncTasks - Kelola Tugas Kelompok dengan Mudah</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Floating animation for decorative circles */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(12deg); }
            50% { transform: translateY(-10px) rotate(12deg); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(10px); }
        }
        .float-1 { animation: float 6s ease-in-out infinite; }
        .float-2 { animation: float 8s ease-in-out infinite 1s; }
        .float-3 { animation: floatSlow 7s ease-in-out infinite 0.5s; }
        .float-4 { animation: floatReverse 6s ease-in-out infinite 2s; }
        .float-5 { animation: float 5s ease-in-out infinite 1.5s; }
        .float-6 { animation: floatSlow 9s ease-in-out infinite 0.3s; }
        .float-7 { animation: floatReverse 7s ease-in-out infinite 1s; }

        /* Fade in + slide up animations */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .animate-fade-slide-up {
            animation: fadeSlideUp 0.6s ease-out forwards;
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        .animate-fade-in-left {
            animation: fadeInLeft 0.6s ease-out forwards;
        }

        /* Stagger delays for feature items */
        .feature-item:nth-child(1) { animation-delay: 0.1s; }
        .feature-item:nth-child(2) { animation-delay: 0.3s; }
        .feature-item:nth-child(3) { animation-delay: 0.5s; }

        /* Input focus styles */
        .input-field:focus {
            border-color: #7c3aed !important;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15) !important;
        }

        /* Password toggle button */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            padding: 4px;
            transition: color 0.2s;
        }
        .password-toggle:hover {
            color: #6b7280;
        }

        /* Button hover/active states */
        .btn-submit {
            transition: all 0.3s ease !important;
        }
        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px) scale(1.02) !important;
            box-shadow: 0 10px 40px -10px rgba(124, 58, 237, 0.5) !important;
        }
        .btn-submit:active:not(:disabled) {
            transform: translateY(0) scale(0.98) !important;
        }
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Spinner animation */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .spinner {
            animation: spin 1s linear infinite;
        }

        /* Checkbox hover effect */
        .checkbox-custom {
            transition: all 0.2s;
        }
        .checkbox-custom:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        /* Link hover effects */
        .link-hover {
            transition: all 0.2s;
        }
        .link-hover:hover {
            color: #5b21b6;
        }

        /* Logo pulse on load */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.2); }
            50% { box-shadow: 0 0 20px 5px rgba(255, 255, 255, 0.3); }
        }
        .logo-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        /* Form container initial state for animation */
        .form-container {
            opacity: 0;
            animation: fadeSlideUp 0.6s ease-out 0.2s forwards;
        }

        /* Feature items initial state */
        .feature-item {
            opacity: 0;
            animation: fadeInLeft 0.5s ease-out forwards;
        }

        /* Left panel content initial state */
        .left-content {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }

        /* Smooth scrollbar for form */
        .form-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .form-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .form-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 2px;
        }
    </style>
</head>
<body class="m-0 p-0 font-sans text-gray-900 antialiased">
    <div class="flex h-screen w-screen overflow-hidden">

        {{-- LEFT PANEL: Branding (~40%) --}}
        <div class="hidden md:flex w-2/5 h-full flex-col justify-center items-start px-12 bg-gradient-to-br from-indigo-600 to-purple-700 relative overflow-hidden">

            {{-- Geometric background shapes --}}
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-20 left-10 w-32 h-32 border-2 border-white/10 rounded-full float-1"></div>
                <div class="absolute top-40 right-20 w-48 h-48 border-2 border-white/10 rounded-full float-2"></div>
                <div class="absolute bottom-32 left-1/4 w-24 h-24 bg-white/5 rounded-2xl float-3"></div>
                <div class="absolute bottom-20 right-10 w-36 h-36 border border-white/10 rounded-full float-4"></div>
                <div class="absolute top-1/3 left-1/3 w-16 h-16 bg-gradient-to-br from-cyan-400/20 to-transparent rounded-lg float-5"></div>
                <div class="absolute bottom-40 left-20 w-20 h-20 border border-white/10 rounded-lg float-6"></div>
                <div class="absolute top-10 right-1/3 w-12 h-12 bg-purple-400/20 rounded-full float-7"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 text-white w-full left-content">

                {{-- Logo --}}
                <div class="mb-10">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center logo-glow">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold tracking-tight">SyncTask</span>
                    </div>
                </div>

                {{-- Tagline --}}
                <h1 class="text-4xl font-bold mb-6 leading-tight">
                    Streamlining<br>Efficiency
                </h1>

                {{-- Benefits bullet points --}}
                <div class="space-y-5">
                    <div class="flex items-start gap-4 feature-item">
                        <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-lg">Manage tasks efficiently</p>
                            <p class="text-white/70 text-sm">Organize and prioritize your work with ease</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 feature-item">
                        <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-lg">Real-time collaboration</p>
                            <p class="text-white/70 text-sm">Work together with your team seamlessly</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 feature-item">
                        <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-lg">Stay organized</p>
                            <p class="text-white/70 text-sm">Keep track of all your projects in one place</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT PANEL: Login Form (~60%) --}}
        <div class="flex w-full md:w-3/5 h-full flex-col justify-center items-center bg-white px-8">

            {{-- Mobile Logo (visible only on mobile) --}}
            <div class="md:hidden flex items-center justify-center gap-3 mb-8 absolute top-8 animate-fade-slide-up">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-800">SyncTask</span>
            </div>

            {{-- Form Container --}}
            <div class="w-full max-w-md form-container">

                {{-- Heading --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                    <p class="text-gray-500 mt-1">Sign in to continue to your account</p>
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-5">
                    @csrf

                    {{-- Email Field --}}
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" autofocus
                            class="input-field peer w-full px-4 pt-6 pb-2 border border-gray-200 rounded-xl text-gray-800 placeholder-transparent focus:outline-none transition-all duration-300"
                            placeholder="contoh@email.com"
                            id="email">
                        <label for="email"
                            class="absolute left-4 text-gray-400 transition-all duration-300 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-xs peer-focus:text-purple-600 peer-[:not(:placeholder-shown)]:top-2 peer-[:not(:placeholder-shown)]:text-xs">
                            Email
                        </label>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password Field --}}
                    <div class="relative">
                        <input type="password" name="password"
                            class="input-field peer w-full px-4 pt-6 pb-2 pr-12 border border-gray-200 rounded-xl text-gray-800 placeholder-transparent focus:outline-none transition-all duration-300"
                            placeholder="••••••••"
                            id="password">
                        <label for="password"
                            class="absolute left-4 text-gray-400 transition-all duration-300 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-xs peer-focus:text-purple-600 peer-[:not(:placeholder-shown)]:top-2 peer-[:not(:placeholder-shown)]:text-xs">
                            Password
                        </label>
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                            <svg class="w-5 h-5 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg class="w-5 h-5 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember & Forgot Password --}}
                    <div class="flex justify-between items-center">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" name="remember"
                                class="checkbox-custom w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-0 focus:ring-offset-0 cursor-pointer transition-all duration-200">
                            <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors duration-200">Ingat saya</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-indigo-600 hover:text-purple-700 hover:underline link-hover">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" id="submitBtn"
                        class="btn-submit w-full mt-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-3 rounded-xl shadow-lg shadow-indigo-500/25">
                        <span class="btn-text">Masuk</span>
                        <span class="btn-loading hidden items-center justify-center gap-2">
                            <svg class="w-5 h-5 spinner" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </form>

                {{-- Register Link --}}
                <p class="text-center text-sm text-gray-500 mt-8">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-indigo-600 hover:text-purple-700 hover:underline link-hover">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>

    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeOpen = togglePassword.querySelector('.eye-open');
        const eyeClosed = togglePassword.querySelector('.eye-closed');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'text') {
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        });

        // Form submission loading state
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');

        loginForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');
            btnLoading.classList.add('flex');
        });

        // Add focus effect on input fields
        const inputs = document.querySelectorAll('.input-field');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Add subtle hover effect to feature items
        const featureItems = document.querySelectorAll('.feature-item');
        featureItems.forEach((item, index) => {
            item.style.transition = `opacity 0.5s ease ${0.1 + index * 0.2}s, transform 0.5s ease ${0.1 + index * 0.2}s`;
        });
    </script>
</body>
</html>