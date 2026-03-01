<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Los Siete Viajes del Compañero - Caballeros de los Andes Nro. 181</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#f4c025', 500: '#d4af37', 600: '#c99b1a' },
                    },
                    fontFamily: {
                        cinzel: ['Cinzel', 'serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 30s linear infinite',
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .gold-glow { text-shadow: 0 0 20px rgba(244, 192, 37, 0.5), 0 0 40px rgba(244, 192, 37, 0.3); }
        .card-hover { transition: all 0.4s ease; }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(244, 192, 37, 0.3); }
        
        .btn-gold {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%);
            border: 1px solid rgba(244, 192, 37, 0.4);
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.3) 0%, rgba(244, 192, 37, 0.1) 100%);
            border-color: rgba(244, 192, 37, 0.7);
            box-shadow: 0 0 40px rgba(244, 192, 37, 0.5);
            transform: translateY(-2px);
        }
        
        /* Botón Esotérico de Retorno */
        .esoteric-back-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 100;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.3) 0%, rgba(244, 192, 37, 0.1) 100%);
            border: 2px solid rgba(244, 192, 37, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 30px rgba(244, 192, 37, 0.3);
            animation: esoteric-pulse 3s ease-in-out infinite;
        }
        .esoteric-back-btn:hover {
            transform: scale(1.1) rotate(-360deg);
            box-shadow: 0 0 50px rgba(244, 192, 37, 0.6);
            border-color: rgba(244, 192, 37, 0.8);
        }
        @keyframes esoteric-pulse {
            0%, 100% { box-shadow: 0 0 30px rgba(244, 192, 37, 0.3); }
            50% { box-shadow: 0 0 50px rgba(244, 192, 37, 0.5); }
        }
        .esoteric-back-btn .material-symbols-outlined {
            font-size: 32px;
            color: #f4c025;
        }
        
        @media (max-width: 640px) {
            .esoteric-back-btn {
                width: 60px;
                height: 60px;
                bottom: 20px;
                right: 20px;
            }
            .esoteric-back-btn .material-symbols-outlined {
                font-size: 28px;
            }
        }
        
        /* Esoteric Images Grid */
        .esoteric-image-card {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            aspect-square;
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.1) 0%, rgba(244, 192, 37, 0.05) 100%);
            border: 1px solid rgba(244, 192, 37, 0.2);
        }
        .esoteric-image-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(244, 192, 37, 0.1) 50%, transparent 70%);
            animation: shimmer 8s linear infinite;
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        .esoteric-image-card .material-symbols-outlined {
            font-size: 80px;
            background: linear-gradient(135deg, #f4c025 0%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.5));
        }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #f4c025 0%, #c99b1a 100%); border-radius: 4px; }
    </style>
</head>
<body class="bg-black text-white overflow-x-hidden">
    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] border border-gold-400/10 rounded-full animate-spin-slow opacity-20"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] border border-gold-400/15 rounded-full animate-spin-slow opacity-30" style="animation-direction: reverse;"></div>
    </div>

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-xl border-b border-gold-400/10">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center gap-4">
                    <div class="w-12 h-12 relative">
                        <div class="absolute inset-0 bg-gold-400/20 rounded-full blur-lg animate-pulse-slow"></div>
                        <img src="../../logo/logom.png" alt="Logo" class="w-full h-full object-contain relative z-10" style="filter: drop-shadow(0 0 10px rgba(244, 192, 37, 0.5));" />
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-white font-cinzel text-lg font-bold tracking-wider">LOS SIETE VIAJES</h1>
                        <p class="text-gold-400/70 text-xs tracking-[0.2em]">EL CAMINO DEL COMPAÑERO</p>
                    </div>
                </a>
                <a href="index.php" class="btn-gold inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-gold-400 font-semibold text-sm">
                    <span class="material-symbols-outlined">home</span>
                    <span class="hidden md:inline">Volver al Inicio</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Botón Esotérico de Retorno (Flotante) -->
    <a href="index.php" class="esoteric-back-btn" title="Volver a la Página Principal">
        <span class="material-symbols-outlined">home</span>
    </a>

    <!-- Main Content -->
    <main class="relative z-10 pt-24">
        <!-- Hero Section -->
        <section class="min-h-screen flex items-center justify-center px-6 py-20 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-black via-gold-400/5 to-black"></div>
            
            <div class="container mx-auto max-w-6xl relative z-10">
                <div class="text-center">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-8 border border-gold-400/30 rounded-full bg-gold-400/5 animate-float">
                        <span class="material-symbols-outlined text-gold-400 text-xl">hiking</span>
                        <span class="text-gold-400 text-xs font-semibold tracking-wider">GRADO DE COMPAÑERO</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-white font-cinzel text-4xl md:text-6xl lg:text-7xl font-bold mb-6 gold-glow">
                        Los Siete Viajes<br/>del Compañero
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-gold-400/80 font-cinzel text-xl md:text-2xl italic mb-12">
                        "La Senda de la Instrucción y el Trabajo a través de la Geometría Sagrada"
                    </p>

                    <!-- Divider -->
                    <div class="flex items-center justify-center gap-4 mb-12">
                        <div class="w-24 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                        <span class="material-symbols-outlined text-gold-400 text-3xl">auto_awesome</span>
                        <div class="w-24 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-300 text-lg md:text-xl max-w-4xl mx-auto leading-relaxed mb-16">
                        El Compañero Masón recorre siete viajes simbólicos, cada uno representando un metal, un planeta y una etapa de perfeccionamiento. Es el camino de la instrucción, el trabajo y la superación personal.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="#viajes" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm">
                            <span class="material-symbols-outlined">map</span>
                            <span>Explorar los Viajes</span>
                        </a>
                        <a href="index.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all">
                            <span class="material-symbols-outlined">home</span>
                            <span>Volver al Inicio</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seven Journeys Section -->
        <section id="viajes" class="py-24 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">Detalles de la Senda Sagrada</h2>
                    <p class="text-gray-400 text-lg max-w-3xl mx-auto">Cada viaje representa una etapa de perfeccionamiento en el camino del Compañero</p>
                </div>

                <!-- Esoteric Images Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-16">
                    <!-- Viaje 1: Los 5 Sentidos -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">face</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">Los 5 Sentidos</p>
                    </div>

                    <!-- Viaje 2: Trivium y Quadrivium -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">auto_stories</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">Trivium y Quadrivium</p>
                    </div>

                    <!-- Viaje 3: Misterios Naturales -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">eco</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">Misterios Naturales</p>
                    </div>

                    <!-- Viaje 4: Filosofía -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">psychology</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">Filosofía</p>
                    </div>

                    <!-- Viaje 5: Trabajo Sagrado -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">gavel</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">Trabajo Sagrado</p>
                    </div>

                    <!-- Viaje 6: El Silencio -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">volume_off</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">El Silencio</p>
                    </div>

                    <!-- Viaje 7: La Letra G -->
                    <div class="esoteric-image-card card-hover flex flex-col items-center justify-center p-6 group">
                        <span class="material-symbols-outlined mb-4 group-hover:scale-110 transition-transform">g_mobiledata</span>
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-wider text-center">La Letra G</p>
                    </div>
                </div>

                <!-- Detailed Journeys -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Viaje 1 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">I</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">face</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">Los Cinco Sentidos</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            El primer viaje enseña el dominio de la percepción física: Vista, Oído, Olfato, Gusto y Tacto como puertas al mundo manifestado.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Plata</span>
                        </div>
                    </div>

                    <!-- Viaje 2 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">II</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">auto_stories</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">Trivium y Quadrivium</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Las siete artes liberales: Gramática, Retórica, Dialógica (Trivium) y Aritmética, Geometría, Música, Astronomía (Quadrivium).
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Mercurio</span>
                        </div>
                    </div>

                    <!-- Viaje 3 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">III</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">eco</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">Misterios Naturales</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            El estudio de los fenómenos naturales y las leyes que gobiernan el universo manifestado.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Cobre</span>
                        </div>
                    </div>

                    <!-- Viaje 4 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">IV</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">psychology</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">Filosofía</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            La búsqueda de la sabiduría a través del razonamiento y la contemplación de las grandes preguntas existenciales.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Oro</span>
                        </div>
                    </div>

                    <!-- Viaje 5 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">V</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">gavel</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">Trabajo Sagrado</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            La aplicación práctica de los conocimientos adquiridos en beneficio de la humanidad y el perfeccionamiento propio.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Hierro</span>
                        </div>
                    </div>

                    <!-- Viaje 6 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">VI</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">volume_off</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">El Silencio</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            La virtud del silencio masónico: discreción, prudencia y la capacidad de escuchar la voz interior.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Estaño</span>
                        </div>
                    </div>

                    <!-- Viaje 7 -->
                    <div class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/20 rounded-2xl p-8 shadow-[0_0_40px_rgba(244,192,37,0.1)]">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gold-400/40 font-cinzel text-5xl font-bold">VII</span>
                            <span class="material-symbols-outlined text-gold-400 text-4xl">g_mobiledata</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-4">La Letra G</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Geometría, Gnosis, Generación. La letra sagrada que contiene todos los misterios del universo.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-gold-400/60 text-xs">
                            <span class="material-symbols-outlined text-sm">circle</span>
                            <span>Metal: Plomo</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 px-6">
            <div class="container mx-auto max-w-4xl text-center">
                <div class="w-24 h-24 mx-auto mb-8 relative">
                    <div class="absolute inset-0 bg-gold-400/20 rounded-full blur-2xl animate-pulse-slow"></div>
                    <img src="../../logo/logom.png" alt="Logo" class="w-full h-full object-contain relative z-10" style="filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.5));" />
                </div>
                <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">¿Deseas Profundizar?</h2>
                <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
                    Explora todos los símbolos masónicos y descubre los misterios del Templo.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="index.php" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">home</span>
                        <span>Volver al Inicio</span>
                    </a>
                    <a href="../templo.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">temple_hindu</span>
                        <span>Conocer el Templo</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-gold-400/10 bg-black/80 backdrop-blur-xl py-12 px-6">
        <div class="container mx-auto max-w-6xl text-center">
            <div class="flex items-center justify-center gap-4 mb-6">
                <img alt="Logo" class="w-12 h-12 object-contain opacity-70" src="../../logo/logom.png" style="filter: drop-shadow(0 0 10px rgba(244, 192, 37, 0.5));" />
                <div class="text-left">
                    <p class="text-gold-400/70 text-xs tracking-wider uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
                    <p class="text-gray-500 text-xs">Rito Escocés Antiguo y Aceptado</p>
                </div>
            </div>
            <p class="text-gold-400/50 text-xs tracking-[0.3em] uppercase mb-4">A:. L:. G:. D:. G:. A:. D:. U:.</p>
            <p class="text-gray-700 text-xs">© 6024 Todos los derechos reservados</p>
        </div>
    </footer>

    <script>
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
    </script>
</body>
</html>
