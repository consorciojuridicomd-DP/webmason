<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R:. L:. S:. Caballeros de los Andes Nro. 181</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#f4c025',
                            500: '#d4af37',
                            600: '#c99b1a',
                        },
                    },
                    fontFamily: {
                        cinzel: ['Cinzel', 'serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 20s linear infinite',
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(244, 192, 37, 0.3); }
            50% { box-shadow: 0 0 40px rgba(244, 192, 37, 0.6), 0 0 60px rgba(244, 192, 37, 0.3); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        @keyframes rotate-glow {
            0%, 100% { filter: drop-shadow(0 0 10px rgba(244, 192, 37, 0.5)); }
            50% { filter: drop-shadow(0 0 30px rgba(244, 192, 37, 0.8)) drop-shadow(0 0 50px rgba(244, 192, 37, 0.4)); }
        }
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .font-cinzel { font-family: 'Cinzel', serif; }

        .gold-glow {
            text-shadow: 0 0 20px rgba(244, 192, 37, 0.5),
                        0 0 40px rgba(244, 192, 37, 0.3),
                        0 0 60px rgba(244, 192, 37, 0.2);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(244, 192, 37, 0.3);
        }

        .btn-gold {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%);
            border: 1px solid rgba(244, 192, 37, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(244, 192, 37, 0.4), transparent);
            transition: left 0.6s ease;
        }
        .btn-gold:hover::before {
            left: 100%;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.3) 0%, rgba(244, 192, 37, 0.1) 100%);
            border-color: rgba(244, 192, 37, 0.7);
            box-shadow: 0 0 40px rgba(244, 192, 37, 0.5);
            transform: translateY(-2px);
        }

        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #f4c025;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }

        .masonic-bg {
            background-image:
                radial-gradient(circle at 50% 50%, rgba(244, 192, 37, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(244, 192, 37, 0.04) 0%, transparent 70%);
        }

        /* Sacred Geometry Animation */
        .sacred-geometry {
            position: absolute;
            border: 1px solid rgba(244, 192, 37, 0.15);
            border-radius: 50%;
            animation: rotate-geometry 40s linear infinite;
        }
        @keyframes rotate-geometry {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Mystical Particles */
        .mystical-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(244, 192, 37, 0.8);
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(244, 192, 37, 0.8);
            animation: particle-float 10s ease-in-out infinite;
        }
        @keyframes particle-float {
            0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            50% { transform: translateY(-100px) translateX(50px); }
        }

        /* Holographic Effect */
        .holographic-card {
            position: relative;
            overflow: hidden;
        }
        .holographic-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(244, 192, 37, 0.1) 50%,
                transparent 70%
            );
            animation: hologram-shine 8s linear infinite;
        }
        @keyframes hologram-shine {
            0% { transform: translateX(-50%) translateY(-50%) rotate(0deg); }
            100% { transform: translateX(50%) translateY(50%) rotate(360deg); }
        }

        /* Masonic Symbols Float */
        .floating-symbol {
            position: absolute;
            font-size: 24px;
            color: rgba(244, 192, 37, 0.3);
            animation: symbol-float 15s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes symbol-float {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
            50% { transform: translateY(-50px) rotate(180deg); opacity: 0.6; }
        }

        /* Neon Border Effect */
        .neon-border {
            position: relative;
        }
        .neon-border::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, #f4c025, transparent, #f4c025);
            border-radius: inherit;
            z-index: -1;
            opacity: 0.5;
            animation: neon-pulse 3s ease-in-out infinite;
        }
        @keyframes neon-pulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.7; }
        }

        /* Energy Orb */
        .energy-orb {
            position: absolute;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(244, 192, 37, 0.4) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(20px);
            animation: orb-pulse 5s ease-in-out infinite;
        }
        @keyframes orb-pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.5); opacity: 0.8; }
        }

        /* Mobile Menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        .mobile-menu.active {
            transform: translateX(0);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #f4c025 0%, #c99b1a 100%);
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #ffd740 0%, #f4c025 100%);
        }

        /* Compass Animation */
        .compass-rotate {
            animation: compass-rotate 60s linear infinite;
        }
        @keyframes compass-rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-black text-white overflow-x-hidden">
    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none">
        <!-- Sacred Geometry Rings -->
        <div class="sacred-geometry" style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 900px; height: 900px; border-color: rgba(244, 192, 37, 0.08);"></div>
        <div class="sacred-geometry" style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 700px; height: 700px; border-color: rgba(244, 192, 37, 0.12); animation-direction: reverse; animation-duration: 50s;"></div>
        <div class="sacred-geometry" style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 500px; height: 500px; border-color: rgba(244, 192, 37, 0.15);"></div>
        
        <!-- Mystical Particles -->
        <div class="mystical-particle" style="top: 10%; left: 15%;"></div>
        <div class="mystical-particle" style="top: 20%; left: 85%; animation-delay: 2s;"></div>
        <div class="mystical-particle" style="top: 65%; left: 12%; animation-delay: 4s;"></div>
        <div class="mystical-particle" style="top: 75%; left: 78%; animation-delay: 6s;"></div>
        <div class="mystical-particle" style="top: 45%; left: 92%; animation-delay: 8s;"></div>
        <div class="mystical-particle" style="top: 88%; left: 35%; animation-delay: 10s;"></div>
        
        <!-- Floating Masonic Symbols -->
        <span class="floating-symbol" style="top: 15%; left: 10%;">⚛</span>
        <span class="floating-symbol" style="top: 25%; left: 90%;">✡</span>
        <span class="floating-symbol" style="top: 70%; left: 8%;">☯</span>
        <span class="floating-symbol" style="top: 80%; left: 92%;">⚜</span>
        
        <!-- Energy Orbs -->
        <div class="energy-orb" style="top: 20%; left: 30%;"></div>
        <div class="energy-orb" style="top: 70%; left: 70%; animation-delay: 2.5s;"></div>
    </div>

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-xl border-b border-gold-400/10">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo Circular Giratorio -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 relative" style="animation: compass-rotate 20s linear infinite;">
                        <div class="absolute inset-0 rounded-full" style="background: conic-gradient(from 0deg, #f4c025, #ffd740, #f4c025); filter: blur(4px);"></div>
                        <div class="absolute inset-0.5 rounded-full overflow-hidden relative z-10" style="box-shadow: 0 0 15px rgba(244, 192, 37, 0.8);">
                            <img src="logo/logom.png" alt="Logo" class="w-full h-full object-cover rounded-full" style="filter: drop-shadow(0 0 8px rgba(244, 192, 37, 0.8));" />
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-white font-cinzel text-lg font-bold tracking-wider">CABALLEROS DE LOS ANDES</h1>
                        <p class="text-gold-400/70 text-xs tracking-[0.2em]">Nro. 181 · R:. E:. A:. A:.</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-8">
                    <a href="#inicio" class="nav-link text-gray-300 hover:text-gold-400 text-sm font-medium transition-colors">Inicio</a>
                    <a href="#simbolos" class="nav-link text-gray-300 hover:text-gold-400 text-sm font-medium transition-colors">Símbolos</a>
                    <a href="#contacto" class="nav-link text-gray-300 hover:text-gold-400 text-sm font-medium transition-colors">Contáctanos</a>
                    <a href="auth/login.php" class="btn-gold inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-gold-400 font-semibold text-sm">
                        <span class="material-symbols-outlined text-base">login</span>
                        <span>Acceso</span>
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="lg:hidden text-gold-400 p-2">
                    <span class="material-symbols-outlined text-3xl">menu</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu fixed top-0 right-0 h-full w-80 bg-black/95 backdrop-blur-xl z-50 border-l border-gold-400/10">
        <div class="p-6">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <img src="logo/logom.png" alt="Logo" class="w-10 h-10 object-contain" />
                    <span class="text-white font-cinzel font-bold">Menú</span>
                </div>
                <button onclick="toggleMobileMenu()" class="text-gold-400">
                    <span class="material-symbols-outlined text-3xl">close</span>
                </button>
            </div>
            <nav class="space-y-4">
                <a href="#inicio" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-gold-400 py-2 transition-colors">Inicio</a>
                <a href="#simbolos" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-gold-400 py-2 transition-colors">Símbolos</a>
                <a href="#recursos" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-gold-400 py-2 transition-colors">Recursos</a>
                <a href="auth/login.php" onclick="toggleMobileMenu()" class="block btn-gold text-gold-400 py-3 px-4 rounded-lg text-center font-semibold">Acceso Hermanos</a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="relative z-10">
        <!-- Hero Section -->
        <section id="inicio" class="min-h-screen flex items-center justify-center px-6 pt-20 relative overflow-hidden">
            
            <!-- SOLAR SYSTEM - Solo Anillos y Signos (SIN logo SOL) -->
            <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                <!-- SOLAR SYSTEM CONTAINER - Centered -->
                <div class="relative w-[800px] h-[800px] md:w-[1000px] md:h-[1000px] flex items-center justify-center">
                    
                    <!-- OVAL ORBIT RINGS (Concentric, Around Center) - SIN LOGO EN EL CENTRO -->
                    <!-- Orbit 1 - Inner -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[350px] h-[280px] md:w-[500px] md:h-[400px] border border-gold-400/30 rounded-[50%] z-0" style="animation: compass-rotate 60s linear infinite;"></div>
                    <!-- Orbit 2 - Middle -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[400px] md:w-[700px] md:h-[550px] border border-gold-400/25 rounded-[50%] z-0" style="animation: compass-rotate 50s linear infinite reverse;"></div>
                    <!-- Orbit 3 - Outer -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[650px] h-[520px] md:w-[900px] md:h-[700px] border border-gold-400/20 rounded-[50%] z-0" style="animation: compass-rotate 70s linear infinite;"></div>
                    
                    <!-- Inner Orbit - 4 Zodiac Signs (REAL Zodiac SVG Icons - Golden) -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[350px] h-[280px] md:w-[500px] md:h-[400px] rounded-[50%] z-20" style="animation: compass-rotate 60s linear infinite;">
                        <!-- ♈ Aries -->
                        <svg class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-12 h-12 md:w-16 md:h-16" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M24 8 L24 40 M20 16 C20 16 16 12 12 16 C12 16 16 20 20 16 M28 16 C28 16 32 12 36 16 C36 16 32 20 28 16 M16 28 C16 28 12 24 12 28 C12 32 16 28 16 28 M32 28 C32 28 36 24 36 28 C36 32 32 28 32 28" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♎ Libra -->
                        <svg class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-12 h-12 md:w-16 md:h-16" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M12 20 L36 20 M24 20 L24 36 M16 36 L32 36 M12 20 C12 20 16 16 24 16 C24 16 32 16 36 20" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♋ Cancer -->
                        <svg class="absolute left-0 top-1/2 -translate-x-1/2 -translate-y-1/2 w-12 h-12 md:w-16 md:h-16" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <circle cx="18" cy="20" r="6" stroke="#f4c025" stroke-width="3" fill="none"/>
                            <circle cx="30" cy="28" r="6" stroke="#f4c025" stroke-width="3" fill="none"/>
                            <path d="M14 24 L34 24" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♑ Capricorn -->
                        <svg class="absolute right-0 top-1/2 translate-x-1/2 -translate-y-1/2 w-12 h-12 md:w-16 md:h-16" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M20 12 C20 12 24 16 24 20 C24 24 20 28 20 28 L20 36 M20 28 C20 28 28 28 32 32 C32 32 36 28 36 24" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    
                    <!-- Middle Orbit - 4 Zodiac Signs (REAL Zodiac SVG Icons - Golden) -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[400px] md:w-[700px] md:h-[550px] rounded-[50%] z-20" style="animation: compass-rotate 50s linear infinite reverse;">
                        <!-- ♉ Taurus -->
                        <svg class="absolute top-[15%] left-[15%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 12px rgba(244, 192, 37, 0.8));">
                            <circle cx="24" cy="20" r="8" stroke="#d4af37" stroke-width="3" fill="none"/>
                            <path d="M16 28 C16 28 12 32 12 36 C12 36 24 40 24 40 C24 40 36 36 36 32 C36 32 32 28 32 28" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♊ Gemini -->
                        <svg class="absolute top-[15%] right-[15%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 12px rgba(244, 192, 37, 0.8));">
                            <circle cx="18" cy="16" r="5" stroke="#d4af37" stroke-width="3" fill="none"/>
                            <circle cx="30" cy="16" r="5" stroke="#d4af37" stroke-width="3" fill="none"/>
                            <path d="M18 21 L18 36 M30 21 L30 36 M14 36 L34 36" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♏ Scorpio -->
                        <svg class="absolute bottom-[15%] left-[15%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 12px rgba(244, 192, 37, 0.8));">
                            <path d="M16 12 L16 28 C16 28 20 32 24 32 C24 32 28 32 28 28 L28 16 C28 16 32 16 32 20 L32 24" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M28 20 L36 12" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♐ Sagittarius -->
                        <svg class="absolute bottom-[15%] right-[15%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 12px rgba(244, 192, 37, 0.8));">
                            <path d="M16 32 L32 16 M32 16 L24 16 M32 16 L32 24" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M16 16 C16 16 20 20 24 24 C24 24 28 28 32 32" stroke="#d4af37" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    
                    <!-- Outer Orbit - 4 Zodiac Signs (REAL Zodiac SVG Icons - Golden) -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[650px] h-[520px] md:w-[900px] md:h-[700px] rounded-[50%] z-20" style="animation: compass-rotate 70s linear infinite;">
                        <!-- ♍ Virgo -->
                        <svg class="absolute top-[10%] left-[25%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M16 12 L16 28 C16 28 20 32 24 32 C24 32 28 32 28 28 L28 16 C28 16 32 16 32 24 L32 36" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M24 20 L20 24" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♎ Libra (duplicate for balance) -->
                        <svg class="absolute top-[10%] right-[25%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M12 20 L36 20 M24 20 L24 36 M16 36 L32 36 M12 20 C12 20 16 16 24 16 C24 16 32 16 36 20" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♓ Pisces -->
                        <svg class="absolute bottom-[10%] left-[25%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M20 12 C20 12 16 20 16 24 C16 24 20 32 20 36 L20 36" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M28 12 C28 12 32 20 32 24 C32 24 28 32 28 36 L28 36" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M20 24 L28 24" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                        <!-- ♒ Aquarius -->
                        <svg class="absolute bottom-[10%] right-[25%] w-10 h-10 md:w-14 md:h-14" viewBox="0 0 48 48" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.9));">
                            <path d="M16 16 L32 16 M16 24 L32 24 M16 32 L32 32 M20 16 L16 24 L20 32 M28 16 L24 24 L28 32" stroke="#f4c025" stroke-width="3" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    
                    <!-- Twinkling Stars Background - Destellantes -->
                    <div class="absolute inset-0 z-0">
                        <span class="absolute top-[10%] left-[20%] text-xl animate-pulse" style="color: #fff; animation: twinkle 2s ease-in-out infinite;">✦</span>
                        <span class="absolute top-[30%] left-[80%] text-lg animate-pulse" style="color: #fff; animation: twinkle 3s ease-in-out infinite 0.5s;">✦</span>
                        <span class="absolute bottom-[20%] left-[70%] text-xl animate-pulse" style="color: #fff; animation: twinkle 2.5s ease-in-out infinite 1s;">✦</span>
                        <span class="absolute top-[60%] left-[30%] text-lg animate-pulse" style="color: #fff; animation: twinkle 3.5s ease-in-out infinite 1.5s;">✦</span>
                        <span class="absolute top-[15%] left-[50%] text-base animate-pulse" style="color: #fff; animation: twinkle 2s ease-in-out infinite 0.3s;">✦</span>
                        <span class="absolute bottom-[40%] left-[10%] text-xl animate-pulse" style="color: #fff; animation: twinkle 3s ease-in-out infinite 0.7s;">✦</span>
                        <span class="absolute top-[50%] left-[90%] text-lg animate-pulse" style="color: #fff; animation: twinkle 2.5s ease-in-out infinite 1.2s;">✦</span>
                        <span class="absolute bottom-[10%] left-[40%] text-base animate-pulse" style="color: #fff; animation: twinkle 3.5s ease-in-out infinite 0.8s;">✦</span>
                    </div>
                </div>
            </div>
            
            <!-- Content - Above Solar System -->
            <div class="container mx-auto max-w-6xl relative z-30">
                <div class="text-center">
                    <!-- Logo Rotativo - SOL RADIANTE -->
                    <div class="mb-8">
                        <div class="w-24 h-24 md:w-32 md:h-32 mx-auto relative" style="animation: compass-rotate 20s linear infinite;">
                            <!-- Borde Radiante como el Sol -->
                            <div class="absolute inset-0 rounded-full" style="background: conic-gradient(from 0deg, #f4c025, #ffd740, #f4c025, #ffd740, #f4c025); filter: blur(8px);"></div>
                            
                            <!-- Logo Circular -->
                            <div class="absolute inset-1 rounded-full overflow-hidden relative z-10" style="box-shadow: 0 0 30px rgba(244, 192, 37, 0.8), 0 0 60px rgba(244, 192, 37, 0.4);">
                                <img src="logo/logom.png" alt="Logo Masónico" class="w-full h-full object-cover rounded-full" style="filter: drop-shadow(0 0 15px rgba(244, 192, 37, 0.8));" />
                            </div>
                        </div>
                    </div>
                    
                    <!-- Título Principal -->
                    <h1 class="text-white font-cinzel text-4xl md:text-6xl lg:text-7xl font-bold mb-2 leading-tight">
                        R:. L:. S:.
                    </h1>
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl lg:text-6xl font-bold mb-4 gold-glow">
                        CABALLEROS DE LOS ANDES
                    </h2>
                    <h3 class="text-white font-cinzel text-2xl md:text-4xl font-bold mb-6">
                        NRO. 181
                    </h3>

                    <!-- Quote -->
                    <p class="text-gold-400/80 font-cinzel text-lg md:text-xl italic mb-12 max-w-3xl mx-auto">
                        "La Masonería es luz que ilumina el camino del conocimiento"
                    </p>

                    <!-- Divider -->
                    <div class="flex items-center justify-center gap-4 mb-12">
                        <div class="w-16 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                        <span class="material-symbols-outlined text-gold-400 text-2xl">gavel</span>
                        <div class="w-16 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-400 text-base md:text-lg mb-12 max-w-2xl mx-auto leading-relaxed">
                        Bienvenido al portal digital de nuestra Resp:. Log:. Simb:. 
                        Explora los sagrados <span class="text-gold-400 font-semibold">símbolos</span>, 
                        antiguas <span class="text-gold-400 font-semibold">enseñanzas</span> y 
                        eternos <span class="text-gold-400 font-semibold">misterios</span>.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="#simbolos" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm w-full sm:w-auto justify-center">
                            <span class="material-symbols-outlined">auto_stories</span>
                            <span>Explorar Símbolos</span>
                        </a>
                        <a href="templo.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all w-full sm:w-auto justify-center">
                            <span class="material-symbols-outlined">temple_hindu</span>
                            <span>Conocer el Templo</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Symbols Section -->
        <section id="simbolos" class="py-24 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-7xl">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-6 border border-gold-400/30 rounded-full bg-gold-400/5">
                        <span class="material-symbols-outlined text-gold-400 text-xl">auto_stories</span>
                        <span class="text-gold-400 text-xs font-semibold tracking-wider">ENSEÑANZAS SAGRADAS</span>
                    </div>
                    <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">Símbolos Masónicos</h2>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <div class="w-24 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                        <span class="material-symbols-outlined text-gold-400 text-2xl">workspace_premium</span>
                        <div class="w-24 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                    </div>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">"Cada símbolo es una llave que abre las puertas del conocimiento"</p>
                </div>

                <!-- Symbols Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- El Ara -->
                    <a href="stitch_masonic_lodge_landing_page/el_ara_y_las_tres_grandes_luces/code.html" class="holographic-card card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">temple_hindu</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">El Ara Sagrada</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Centro espiritual del Templo donde descansan las Tres Grandes Luces</p>
                    </a>

                    <!-- Columnas -->
                    <a href="stitch_masonic_lodge_landing_page/las_columnas_del_templo/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">balcony</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Las Columnas</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Boaz y Jachin - Fuerza y Estabilidad en el umbral</p>
                    </a>

                    <!-- Delta -->
                    <a href="stitch_masonic_lodge_landing_page/el_delta_luminoso/index.php" class="holographic-card card-hover bg-black/50 backdrop-blur-sm border border-gold-400/20 rounded-2xl p-8 block shadow-[0_0_40px_rgba(244,192,37,0.1)]">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center animate-pulse-slow">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">light_mode</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Delta Luminoso</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">El triángulo sagrado del G:.A:.D:.U:.</p>
                    </a>

                    <!-- Estrella -->
                    <a href="stitch_masonic_lodge_landing_page/la_estrella_flam_gera/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">star</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Estrella Flamenante</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">La estrella de cinco puntas del iniciado</p>
                    </a>

                    <!-- Pavimento -->
                    <a href="stitch_masonic_lodge_landing_page/el_pavimento_de_mosaico/index.php" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">grid_4x4</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Pavimento de Mosaico</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">La dualidad de la existencia humana</p>
                    </a>

                    <!-- Siete Viajes -->
                    <a href="stitch_masonic_lodge_landing_page/los_siete_viajes_del_compa_ero/index.php" class="holographic-card card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">hiking</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Los Siete Viajes</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">El camino iniciático del Compañero</p>
                    </a>
                </div>

                <!-- View All -->
                <div class="text-center mt-12">
                    <a href="simbolismo.php" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm">
                        <span class="material-symbols-outlined">menu_book</span>
                        <span>Ver Todo el Simbolismo</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Resources Section -->
        <section id="recursos" class="py-24 px-6">
            <div class="container mx-auto max-w-7xl">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-6 border border-gold-400/30 rounded-full bg-gold-400/5">
                        <span class="material-symbols-outlined text-gold-400 text-xl">temple_hindu</span>
                        <span class="text-gold-400 text-xs font-semibold tracking-wider">EL TEMPLO INTERIOR</span>
                    </div>
                    <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">Recursos Masónicos</h2>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <div class="w-24 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                        <span class="material-symbols-outlined text-gold-400 text-2xl">gavel</span>
                        <div class="w-24 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                    </div>
                </div>

                <!-- Resources Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="stitch_masonic_lodge_landing_page/galer_a_de_hermanos_elegidos/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">people</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Hermanos</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/las_joyas_de_la_logia/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">diamond</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Joyas</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/la_cadena_de_uni_n/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">link</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Cadena</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/las_siete_artes_liberales/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">school</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Artes</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/venerable_maestro_y_dignatarios/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">workspace_premium</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Dignatarios</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/tablero_del_maestro/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">dashboard</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Tablero</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/lbum_de_la_fraternidad/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">photo_album</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">Fraternidad</p>
                    </a>

                    <a href="stitch_masonic_lodge_landing_page/gran_arquitecto_del_universo/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-xl p-6 text-center block">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">auto_stories</span>
                        </div>
                        <p class="text-gray-300 text-sm font-medium">G.A.D.U.</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- Contáctanos Section -->
        <section id="contacto" class="py-24 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-4xl">
                <div class="text-center mb-16">
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-8 border border-gold-400/30 rounded-full bg-gold-400/5">
                        <span class="material-symbols-outlined text-gold-400 text-xl">mail</span>
                        <span class="text-gold-400 text-xs font-semibold tracking-wider">CONTÁCTANOS</span>
                    </div>
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">¿Deseas Contactar la Logia?</h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        Estamos aquí para responder tus preguntas sobre la Masonería y nuestros trabajos.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <!-- Email -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">mail</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-lg font-bold mb-2">Email</h3>
                        <p class="text-gray-400 text-sm">contacto@logia181.com</p>
                    </div>

                    <!-- Ubicación -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">location_on</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-lg font-bold mb-2">Ubicación</h3>
                        <p class="text-gray-400 text-sm">Lima, Perú</p>
                    </div>

                    <!-- Redes -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gold-400/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-gold-400 text-4xl">share</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-lg font-bold mb-2">Redes</h3>
                        <p class="text-gray-400 text-sm">Próximamente</p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 md:p-12">
                    <h3 class="text-gold-400 font-cinzel text-2xl font-bold mb-6 text-center">Envíanos un Mensaje</h3>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Nombre</label>
                                <input type="text" class="w-full bg-black/50 border border-gold-400/20 rounded-xl px-4 py-3 text-white focus:border-gold-400 focus:outline-none transition-colors" placeholder="Tu nombre" />
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Email</label>
                                <input type="email" class="w-full bg-black/50 border border-gold-400/20 rounded-xl px-4 py-3 text-white focus:border-gold-400 focus:outline-none transition-colors" placeholder="tu@email.com" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Asunto</label>
                            <input type="text" class="w-full bg-black/50 border border-gold-400/20 rounded-xl px-4 py-3 text-white focus:border-gold-400 focus:outline-none transition-colors" placeholder="Asunto del mensaje" />
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Mensaje</label>
                            <textarea rows="5" class="w-full bg-black/50 border border-gold-400/20 rounded-xl px-4 py-3 text-white focus:border-gold-400 focus:outline-none transition-colors resize-none" placeholder="Escribe tu mensaje aquí..."></textarea>
                        </div>
                        <button type="submit" class="w-full btn-gold py-4 rounded-xl text-gold-400 font-bold uppercase tracking-wider text-sm">
                            <span class="material-symbols-outlined inline-block align-middle mr-2">send</span>
                            Enviar Mensaje
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-32 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-4xl text-center">
                <div class="w-24 h-24 mx-auto mb-8 relative">
                    <div class="absolute inset-0 bg-gold-400/20 rounded-full blur-2xl animate-pulse-slow"></div>
                    <img src="logo/logom.png" alt="Logo" class="w-full h-full object-contain relative z-10" style="filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.5));" />
                </div>
                <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">¿Interesado en la Masonería?</h2>
                <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
                    Si buscas luz, conocimiento y fraternidad, estás en el lugar correcto.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="auth/login.php" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">login</span>
                        <span>Acceso Hermanos</span>
                    </a>
                    <a href="#simbolos" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">auto_stories</span>
                        <span>Explorar Símbolos</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-gold-400/10 bg-black/80 backdrop-blur-xl py-12 px-6">
        <div class="container mx-auto max-w-6xl">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-4">
                    <img alt="Logo" class="w-12 h-12 object-contain opacity-70 grayscale hover:grayscale-0 transition-all" src="logo/logom.png" />
                    <div class="text-left">
                        <p class="text-gold-400/70 text-xs tracking-wider uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
                        <p class="text-gray-500 text-xs">Rito Escocés Antiguo y Aceptado</p>
                    </div>
                </div>
                
                <div class="flex gap-6">
                    <a href="#" class="text-gray-500 hover:text-gold-400 transition-colors">
                        <span class="material-symbols-outlined text-2xl">public</span>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-gold-400 transition-colors">
                        <span class="material-symbols-outlined text-2xl">mail</span>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-gold-400 transition-colors">
                        <span class="material-symbols-outlined text-2xl">share</span>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gold-400/10 mt-8 pt-8 text-center">
                <p class="text-gold-400/50 text-xs tracking-[0.3em] uppercase mb-4">A:. L:. G:. D:. G:. A:. D:. U:.</p>
                <a href="auth/login.php" class="inline-flex items-center gap-2 text-gray-600 hover:text-gold-400 transition-colors text-xs uppercase tracking-wider mb-6">
                    <span class="material-symbols-outlined text-sm">lock</span>
                    <span>Acceso Hermanos</span>
                </a>
                <p class="text-gray-700 text-xs">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
            </div>
        </div>
    </footer>

    <!-- Popup del Venerable Maestro - 100% Responsive -->
    <div id="venerablePopup" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 overflow-y-auto">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-sm" onclick="closeVenerablePopup()"></div>

        <div class="relative bg-black/90 backdrop-blur-xl w-full max-w-4xl max-h-[95vh] overflow-y-auto rounded-2xl border border-gold-400/20 shadow-[0_0_100px_rgba(244,192,37,0.2)] my-8">
            <!-- Close Button - Fixed Position on Mobile -->
            <button onclick="closeVenerablePopup()" class="absolute top-4 right-4 z-20 p-2 rounded-full bg-gold-400/10 border border-gold-400/30 hover:bg-gold-400/20 transition-all md:top-6 md:right-6">
                <span class="material-symbols-outlined text-gold-400 text-xl md:text-2xl">close</span>
            </button>

            <!-- Content - Stacked on Mobile, Side-by-Side on Desktop -->
            <div class="flex flex-col md:grid md:grid-cols-2">
                <!-- Image - Full Width on Mobile -->
                <div class="relative h-64 md:h-full min-h-[400px] w-full">
                    <img src="imavenerable/imagenvenerable.png" alt="V:. M:. Roberto Macedo Mayo" class="w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/50 to-black/90 md:bg-gradient-to-r md:from-transparent md:to-black/90"></div>
                    <!-- Name Overlay on Mobile -->
                    <div class="absolute bottom-4 left-4 right-4 md:hidden">
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider">Venerable Maestro</p>
                        <p class="text-white text-lg font-bold">Roberto Macedo Mayo</p>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="p-6 md:p-12 flex flex-col justify-center">
                    <!-- Logo Header - Smaller on Mobile -->
                    <div class="flex items-center gap-2 md:gap-3 mb-6">
                        <img src="logo/logom.png" alt="Logo" class="w-10 h-10 md:w-12 md:h-12 object-contain" style="filter: drop-shadow(0 0 10px rgba(244, 192, 37, 0.5));" />
                        <div>
                            <p class="text-gold-400/70 text-[8px] md:text-[9px] uppercase tracking-wider">R:. L:. S:.</p>
                            <p class="text-gray-300 text-xs md:text-xs font-bold uppercase leading-tight">Caballeros Nro. 181</p>
                        </div>
                    </div>

                    <!-- Title Section - Responsive Font Sizes -->
                    <div class="mb-6">
                        <p class="text-gold-400 text-xs md:text-xs font-bold uppercase tracking-widest mb-2">V:. M:.</p>
                        <h2 class="text-white font-cinzel text-2xl md:text-3xl font-bold mb-1 leading-tight">Roberto Macedo Mayo</h2>
                        <p class="text-gray-400 text-xs md:text-sm italic">Venerable Maestro</p>
                    </div>

                    <!-- Divider -->
                    <div class="w-20 md:w-24 h-px bg-gradient-to-r from-transparent via-gold-400 to-transparent mb-6"></div>

                    <!-- Message - Responsive Text -->
                    <div class="mb-6">
                        <p class="text-gray-300 text-sm md:text-base leading-relaxed mb-3">
                            <span class="text-gold-400 font-semibold">¡Hermanos y visitantes bienvenidos!</span>
                        </p>
                        <p class="text-gray-400 text-sm md:text-base leading-relaxed mb-3">
                            Es un honor darles la bienvenida a nuestro portal digital. En este espacio sagrado, la luz del conocimiento masónico ilumina cada rincón.
                        </p>
                        <p class="text-gold-400/80 italic text-sm md:text-base leading-relaxed border-l-2 border-gold-400/40 pl-3 md:pl-4 py-2 md:py-3 bg-gold-400/5 rounded-r-lg">
                            "La Masonería no construye templos de piedra, sino templos vivos de corazones puros."
                        </p>
                    </div>

                    <!-- Signature - Responsive -->
                    <div class="flex items-center gap-3 md:gap-4 pt-4 md:pt-6 border-t border-gold-400/20">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-gold-400/10 border border-gold-400/30 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-gold-400 text-xl md:text-2xl">workspace_premium</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-gold-400 text-xs md:text-sm font-bold truncate">V:. M:. Roberto Macedo Mayo</p>
                            <p class="text-gray-500 text-[10px] md:text-xs uppercase truncate">R:. L:. S:. Caballeros de los Andes</p>
                        </div>
                    </div>

                    <!-- Masonic Motto - Responsive -->
                    <div class="mt-6 md:mt-8 text-center">
                        <p class="text-gold-400/50 text-[9px] md:text-[10px] tracking-[0.3em] uppercase">A:. L:. G:. D:. G:. A:. D:. U:.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile Menu
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Popup
        window.addEventListener('load', function() {
            const shown = localStorage.getItem('venerablePopupShown');
            // Forzar mostrar el popup SIEMPRE
            setTimeout(() => {
                const popup = document.getElementById('venerablePopup');
                if (popup) {
                    popup.classList.remove('hidden');
                    popup.classList.add('flex');
                }
            }, 1500); // Mostrar después de 1.5 segundos
        });

        function closeVenerablePopup() {
            const popup = document.getElementById('venerablePopup');
            if (popup) {
                popup.classList.add('hidden');
                popup.classList.remove('flex');
                localStorage.setItem('venerablePopupShown', 'true');
            }
        }
    </script>
</body>
</html>
