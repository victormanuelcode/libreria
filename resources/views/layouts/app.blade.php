<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookSocial - Descubre y Comparte Libros')</title>
    <meta name="description" content="La red social de libros donde descubres, compartes y conectas con otros lectores">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📚</text></svg>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #ff6b6b;
            --success-color: #1dd1a1;
            --text-primary: #1a1a1a;
            --text-secondary: #666;
            --text-muted: #999;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.12);
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background: var(--bg-secondary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER STYLES */
        .main-header {
            background: var(--bg-primary);
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--border-color);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .logo:hover {
            transform: translateY(-1px);
        }

        .logo-icon {
            font-size: 2rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            list-style: none;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 20px;
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color);
            background: rgba(102, 126, 234, 0.1);
        }

        .nav-link.admin {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 8px 16px;
        }

        .nav-link.admin:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .user-avatar:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        .welcome-text {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .logout-btn {
            background: none;
            border: 2px solid var(--border-color);
            color: var(--text-secondary);
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
            background: rgba(255, 107, 107, 0.1);
        }

        .auth-links {
            display: flex;
            gap: 15px;
        }

        .auth-link {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: var(--transition);
        }

        .auth-link.login {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .auth-link.login:hover {
            background: var(--primary-color);
            color: white;
        }

        .auth-link.register {
            background: var(--primary-gradient);
            color: white;
            border: 2px solid transparent;
        }

        .auth-link.register:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        /* MOBILE MENU */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-primary);
        }

        .mobile-nav {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--bg-primary);
            box-shadow: var(--shadow-lg);
            border-top: 1px solid var(--border-color);
            padding: 20px;
        }

        .mobile-nav.active {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
            list-style: none;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-height: calc(100vh - 140px);
        }

        /* FOOTER */
        .main-footer {
            background: var(--text-primary);
            color: white;
            padding: 40px 0 20px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            color: white;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .footer-section p,
        .footer-section a {
            color: #ccc;
            text-decoration: none;
            margin-bottom: 8px;
            display: block;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--primary-color);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #333;
            color: #999;
        }

        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .header-container {
                padding: 0 15px;
            }

            .main-nav {
                display: none;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .logo {
                font-size: 1.3rem;
            }

            .logo-icon {
                font-size: 1.5rem;
            }

            .main-footer {
                padding: 30px 0 15px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* TOAST NOTIFICATIONS */
        .toast {
            position: fixed;
            top: 90px;
            right: 20px;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 15px 20px;
            box-shadow: var(--shadow-lg);
            z-index: 1000;
            transform: translateX(400px);
            transition: var(--transition);
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.success {
            border-left: 4px solid var(--success-color);
        }

        .toast.error {
            border-left: 4px solid var(--accent-color);
        }

        /* LOADING SPINNER */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(102, 126, 234, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* UTILITY CLASSES */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
    </style>
</head>

<body>
    <header class="main-header">
        <div class="header-container">
            <!-- Logo -->
            @if (!request()->is('login') && !request()->is('register'))
                <a href="{{ route('libros.index') }}" class="logo">
                    <span class="logo-icon">📚</span>
                    <span class="logo-text">BookSocial</span>
                </a>
            @else
                <div class="logo">
                    <span class="logo-icon">📚</span>
                    <span class="logo-text">BookSocial</span>
                </div>
            @endif

            <!-- Desktop Navigation -->
            <nav class="main-nav">
                <ul class="nav-links">
                    @if (!request()->is('login') && !request()->is('register'))
                        <li>
                            <a href="{{ route('libros.index') }}" 
                               class="nav-link {{ request()->routeIs('libros.index') ? 'active' : '' }}">
                                🏠 Inicio
                            </a>
                        </li>
                    @endif

                    @auth
                        @if(auth()->user()->rol === 'admin')
                            <li>
                                <a href="{{ route('admin.libros.index') }}" 
                                   class="nav-link admin">
                                    ⚙️ Admin Libros
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.usuarios.index') }}" 
                                   class="nav-link admin">
                                    👥 Usuarios
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- User Menu -->
                <div class="user-menu">
                    @auth
                        <div class="user-avatar" title="{{ auth()->user()->name }}">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="welcome-text">
                            Hola, <strong>{{ explode(' ', auth()->user()->name)[0] }}</strong>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <span>🚪</span> Salir
                            </button>
                        </form>
                    @else
                        <div class="auth-links">
                            <a href="{{ route('login') }}" class="auth-link login">
                                Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="auth-link register">
                                Registrarse
                            </a>
                        </div>
                    @endauth
                </div>
            </nav>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                ☰
            </button>
        </div>

        <!-- Mobile Navigation -->
        <nav class="mobile-nav" id="mobileNav">
            <ul class="mobile-nav-links">
                @if (!request()->is('login') && !request()->is('register'))
                    <li>
                        <a href="{{ route('libros.index') }}" class="nav-link">
                            🏠 Inicio
                        </a>
                    </li>
                @endif

                @auth
                    @if(auth()->user()->rol === 'admin')
                        <li>
                            <a href="{{ route('admin.libros.index') }}" class="nav-link admin">
                                ⚙️ Administrar Libros
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.usuarios.index') }}" class="nav-link admin">
                                👥 Gestionar Usuarios
                            </a>
                        </li>
                    @endif

                    <li style="border-top: 1px solid var(--border-color); padding-top: 15px; margin-top: 15px;">
                        <span class="welcome-text">
                            Bienvenido, <strong>{{ auth()->user()->name }}</strong>
                        </span>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn" style="width: 100%; justify-content: center;">
                                <span>🚪</span> Cerrar Sesión
                            </button>
                        </form>
                    </li>
                @else
    @if (!request()->is('login') && !request()->is('register'))
        <div class="auth-links">
            <a href="{{ route('login') }}" class="auth-link login">
                Iniciar Sesión
            </a>
            <a href="{{ route('register') }}" class="auth-link register">
                Registrarse
            </a>
        </div>
    @endif
@endauth

            </ul>
        </nav>
    </header>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>📚 BookSocial</h3>
                    <p>La red social definitiva para amantes de los libros. Descubre, comparte y conecta con otros lectores apasionados.</p>
                </div>

                <div class="footer-section">
                    <h3>Enlaces Rápidos</h3>
                    <a href="{{ route('libros.index') }}">Explorar Libros</a>
                    <a href="#">Géneros Populares</a>
                    <a href="#">Autores Destacados</a>
                    <a href="#">Comunidad</a>
                </div>

                <div class="footer-section">
                    <h3>Soporte</h3>
                    <a href="#">Centro de Ayuda</a>
                    <a href="#">Términos de Servicio</a>
                    <a href="#">Política de Privacidad</a>
                    <a href="#">Contacto</a>
                </div>

                <div class="footer-section">
                    <h3>Síguenos</h3>
                    <div class="social-links">
                        <a href="#" class="social-link" title="Facebook">📘</a>
                        <a href="#" class="social-link" title="Twitter">🐦</a>
                        <a href="#" class="social-link" title="Instagram">📷</a>
                        <a href="#" class="social-link" title="LinkedIn">💼</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© {{ date('Y') }} BookSocial. Hecho con ❤️ para los amantes de la lectura.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileNav = document.getElementById('mobileNav');
            mobileNav.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileNav = document.getElementById('mobileNav');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (!mobileNav.contains(event.target) && !toggle.contains(event.target)) {
                mobileNav.classList.remove('active');
            }
        });

        // Toast notifications (si necesitas mostrar mensajes)
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type} show`;
            toast.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span>${type === 'success' ? '✅' : '❌'}</span>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }

        // Loading state para botones
        function setButtonLoading(button, loading = true) {
            if (loading) {
                button.disabled = true;
                button.innerHTML = '<span class="loading"></span> Cargando...';
            } else {
                button.disabled = false;
                // Restaurar texto original
            }
        }

        // Auto-hide header on scroll (opcional)
        let lastScrollTop = 0;
        const header = document.querySelector('.main-header');

        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scrolling down
                header.style.transform = 'translateY(-100%)';
            } else {
                // Scrolling up
                header.style.transform = 'translateY(0)';
            }
            
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });
    </script>

    @stack('scripts')
</body>
</html>