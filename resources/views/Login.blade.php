<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PMI Banten</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('SuaraSahabat.png') }}" type="image/png"/>
    <style>
        /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-blue: #1e40af;
            --primary-light: #3b82f6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --white: #ffffff;
            --dark-bg: #0f172a;
            --dark-card: #1e293b;
            --dark-border: #334155;
            --dark-text: #f8fafc;
            --dark-gray: #cbd5e1;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        
        .dark body {
            background-color: var(--dark-bg);
            color: var(--dark-text);
        }
        
        /* Container Styles */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Header Styles */
        .header {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid var(--gray-300);
            background-color: var(--white);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .dark .header {
            border-color: var(--dark-border);
            background-color: var(--dark-bg);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .logo img {
            height: 48px;
            width: auto;
            margin-right: 12px;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--primary-blue);
        }
        
        .logo-subtitle {
            font-size: 16px;
            color: var(--gray-600);
            margin-top: -4px;
        }
        
        .dark .logo-subtitle {
            color: var(--dark-gray);
        }
        
        /* Main Content */
        .main-content {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        
        /* Login Card */
        .login-card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 24px;
            width: 100%;
            animation: fadeIn 0.5s ease-out;
        }
        
        .dark .login-card {
            background-color: var(--dark-card);
        }
        
        @media (min-width: 640px) {
            .login-card {
                padding: 32px;
            }
        }
        
        /* Login Header */
        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }
        
        .login-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        
        .login-logo img {
            width: 80px;
            height: 80px;
        }
        
        @media (min-width: 640px) {
            .login-logo {
                width: 128px;
                height: 128px;
            }
            .login-logo img {
                width: 128px;
                height: 128px;
            }
        }
        
        .login-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 8px;
        }
        
        .dark .login-title {
            color: var(--dark-text);
        }
        
        .login-subtitle {
            font-size: 14px;
            color: var(--gray-500);
        }
        
        .dark .login-subtitle {
            color: var(--dark-gray);
        }
        
        @media (min-width: 640px) {
            .login-title {
                font-size: 24px;
            }
            .login-subtitle {
                font-size: 16px;
            }
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-900);
            margin-bottom: 8px;
        }
        
        .dark .form-label {
            color: var(--dark-text);
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            background-color: var(--white);
            font-size: 16px;
            line-height: 1.5;
            color: var(--gray-900);
            font-family: inherit;
            transition: all 0.2s ease;
        }
        
        .form-input::placeholder {
            color: var(--gray-400);
            font-size: 15px;
        }
        
        .dark .form-input {
            background-color: var(--dark-bg);
            border-color: var(--dark-border);
            color: var(--dark-text);
        }
        
        .dark .form-input::placeholder {
            color: var(--dark-gray);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 18px;
            pointer-events: none;
            transition: color 0.2s ease;
        }
        
        .form-input:focus + .form-icon {
            color: var(--primary-light);
        }
        
        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            color: var(--gray-400);
            transition: all 0.2s ease;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }
        
        .password-toggle:hover {
            color: var(--gray-600);
            background-color: var(--gray-100);
        }
        
        .dark .password-toggle:hover {
            color: var(--dark-text);
            background-color: var(--dark-border);
        }
        
        .password-toggle i {
            font-size: 18px;
        }
        
        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid var(--gray-300);
            border-radius: 4px;
            background-color: var(--white);
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            flex-shrink: 0;
        }
        
        .checkbox:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        
        .checkbox:checked::after {
            content: '✓';
            position: absolute;
            color: var(--white);
            font-size: 14px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .dark .checkbox {
            background-color: var(--dark-bg);
            border-color: var(--dark-border);
        }
        
        .checkbox-label {
            font-size: 14px;
            color: var(--gray-900);
            margin-left: 12px;
            cursor: pointer;
        }
        
        .dark .checkbox-label {
            color: var(--dark-text);
        }
        
        /* Button */
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-light) 100%);
            color: var(--white);
            padding: 16px 24px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s ease;
            font-family: inherit;
            letter-spacing: 0.025em;
        }
        
        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        /* Dark Mode Toggle */
        .dark-mode-toggle {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .toggle-switch {
            width: 48px;
            height: 24px;
            background-color: var(--gray-300);
            border-radius: 9999px;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s ease;
            flex-shrink: 0;
        }
        
        .dark .toggle-switch {
            background-color: var(--gray-600);
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: var(--white);
            border-radius: 50%;
            transition: transform 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }
        
        .toggle-switch.active {
            background-color: var(--primary-blue);
        }
        
        .toggle-switch.active::after {
            transform: translateX(24px);
        }
        
        /* Footer */
        .footer {
            margin-top: 32px;
            text-align: center;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 24px;
            margin-bottom: 16px;
        }
        
        .footer-link {
            font-size: 14px;
            color: var(--gray-500);
            text-decoration: none;
            transition: color 0.2s ease;
            padding: 8px 0;
        }
        
        .footer-link:hover {
            color: var(--primary-blue);
        }
        
        .dark .footer-link {
            color: var(--dark-gray);
        }
        
        .dark .footer-link:hover {
            color: var(--primary-light);
        }
        
        .footer-copyright {
            font-size: 12px;
            color: var(--gray-500);
        }
        
        .dark .footer-copyright {
            color: var(--dark-gray);
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .main-content {
                padding: 24px 12px;
            }
            
            .login-card {
                padding: 20px;
            }
            
            .footer-links {
                gap: 20px;
            }
            
            .footer-link {
                font-size: 13px;
            }
        }
        
        /* Focus styles for accessibility */
        .password-toggle:focus-visible {
            outline: 2px solid var(--primary-light);
            outline-offset: 2px;
        }
        
        .login-btn:focus-visible {
            outline: 2px solid var(--primary-light);
            outline-offset: 2px;
        }
        
        .footer-link:focus-visible {
            outline: 2px solid var(--primary-light);
            outline-offset: 2px;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-pmi-dark">
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="/" class="logo">
                    <img src="{{ asset('SuaraSahabat.png') }}" alt="PMI Banten">
                    <div class="logo-text">
                        <span class="logo-title">Suara</span>
                        <span class="logo-subtitle">Sahabat</span>
                    </div>
                </a>
                
                <!-- Dark Mode Toggle -->
                <div class="dark-mode-toggle">
                    <label class="toggle-label">
                        <input id="dark-mode-toggle" type="checkbox" class="sr-only">
                        <div class="toggle-switch"></div>
                    </label>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="login-container">
            <!-- Login Card -->
            <div class="login-card">
                <div class="login-header">
                    <div class="login-logo">
                        <img src="{{ asset('SuaraSahabat.png') }}" alt="PMI Logo">
                    </div>
                    <h1 class="login-title">Masuk ke Akun Anda</h1>
                    <p class="login-subtitle">Selamat datang kembali di PMI Banten</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    @if ($errors->has('email'))
                    <div style="
                        background-color: #fee2e2;
                        border: 1px solid #f87171;
                        color: #b91c1c;
                        padding: 12px 16px;
                        border-radius: 8px;
                        margin-bottom: 20px;
                        font-size: 14px;
                    ">
                        {{ $errors->first('email') }}
                    </div>
                    @endif
                    
                    <!-- Email Input -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            Alamat Email
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required
                                autocomplete="email"
                                autofocus
                                class="form-input"
                            >
                            <i class="fas fa-envelope form-icon"></i>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="form-group">
                        <label for="password" class="form-label">
                            Kata Sandi
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                                class="form-input"
                            >
                            <i class="fas fa-lock form-icon"></i>
                            <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="checkbox-group">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember" 
                            class="checkbox"
                        >
                        <label for="remember" class="checkbox-label">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-btn">
                        Masuk
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="footer-links">
                    <a href="/" class="footer-link">Beranda</a>
                    <a href="/tentang" class="footer-link">Tentang PMI</a>
                    <a href="/kontak" class="footer-link">Kontak</a>
                    <a href="/privacy" class="footer-link">Privasi</a>
                </div>
                <p class="footer-copyright">
                    &copy; 2025 PMI Banten. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </main>

    <script>
        // Dark mode functionality
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const toggleSwitch = document.querySelector('.toggle-switch');
            const storedDarkMode = localStorage.getItem('dark_mode');
            
            // Set initial state
            if (storedDarkMode === '1') {
                document.documentElement.classList.add('dark');
                toggleSwitch.classList.add('active');
                darkModeToggle.checked = true;
            }
            
            // Toggle dark mode
            darkModeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.documentElement.classList.add('dark');
                    toggleSwitch.classList.add('active');
                    localStorage.setItem('dark_mode', '1');
                } else {
                    document.documentElement.classList.remove('dark');
                    toggleSwitch.classList.remove('active');
                    localStorage.setItem('dark_mode', '0');
                }
            });
            
            // Toggle password visibility
            const togglePassword = document.querySelector('.password-toggle');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.type === 'password' ? 'text' : 'password';
                    passwordInput.type = type;
                    
                    const icon = this.querySelector('i');
                    icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                });
            }
            
            // Custom checkbox functionality
            const checkbox = document.getElementById('remember');
            if (checkbox) {
                checkbox.addEventListener('change', function() {
                    this.setAttribute('aria-checked', this.checked);
                });
            }
        });
    </script>
</body>
</html>