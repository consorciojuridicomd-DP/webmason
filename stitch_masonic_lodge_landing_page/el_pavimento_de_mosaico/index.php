<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pavimento de Mosaico - Caballeros de los Andes Nro. 181</title>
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
                        'shimmer': 'shimmer 3s linear infinite',
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes shimmer { 0% { background-position: -1000px 0; } 100% { background-position: 1000px 0; } }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .gold-glow { text-shadow: 0 0 20px rgba(244, 192, 37, 0.5), 0 0 40px rgba(244, 192, 37, 0.3); }
        
        /* Mosaic Floor Effect */
        .mosaic-floor {
            background-image: 
                linear-gradient(45deg, #1a1a1a 25%, transparent 25%),
                linear-gradient(-45deg, #1a1a1a 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #1a1a1a 75%),
                linear-gradient(-45deg, transparent 75%, #1a1a1a 75%);
            background-size: 80px 80px;
            background-position: 0 0, 0 40px, 40px 40px, 40px 0;
            background-color: #0a0a0a;
        }
        
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 20px 60px rgba(244, 192, 37, 0.3); }
        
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
        
        /* Mystical Particles */
        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(244, 192, 37, 0.8);
            border-radius: 50%;
            animation: float 8s infinite;
            box-shadow: 0 0 15px rgba(244, 192, 37, 0.8);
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
        <div class="particle" style="top: 10%; left: 15%; animation-delay: 0s;"></div>
        <div class="particle" style="top: 20%; left: 85%; animation-delay: 2s;"></div>
        <div class="particle" style="top: 65%; left: 12%; animation-delay: 4s;"></div>
        <div class="particle" style="top: 75%; left: 78%; animation-delay: 6s;"></div>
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
                        <h1 class="text-white font-cinzel text-lg font-bold tracking-wider">PAVIMENTO DE MOSAICO</h1>
                        <p class="text-gold-400/70 text-xs tracking-[0.2em]">LA DUALIDAD DE LA EXISTENCIA</p>
                    </div>
                </a>
                <a href="index.php" class="btn-gold inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-gold-400 font-semibold text-sm">
                    <span class="material-symbols-outlined">home</span>
                    <span class="hidden md:inline">Volver al Inicio</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 pt-24">
        <!-- Hero Section -->
        <section class="min-h-screen flex items-center justify-center px-6 py-20 relative overflow-hidden">
            <!-- Mosaic Floor Background -->
            <div class="absolute inset-0 mosaic-floor opacity-30"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black via-transparent to-black"></div>
            
            <div class="container mx-auto max-w-6xl relative z-10">
                <div class="text-center">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-8 border border-gold-400/30 rounded-full bg-gold-400/5 animate-float">
                        <span class="material-symbols-outlined text-gold-400 text-xl">grid_4x4</span>
                        <span class="text-gold-400 text-xs font-semibold tracking-wider">SÍMBOLO MASÓNICO</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-white font-cinzel text-4xl md:text-6xl lg:text-7xl font-bold mb-6 gold-glow">
                        Pavimento de Mosaico
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-gold-400/80 font-cinzel text-xl md:text-2xl italic mb-12">
                        "La dualidad de la existencia humana"
                    </p>

                    <!-- Divider -->
                    <div class="flex items-center justify-center gap-4 mb-12">
                        <div class="w-24 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                        <span class="material-symbols-outlined text-gold-400 text-3xl">balance</span>
                        <div class="w-24 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-300 text-lg md:text-xl max-w-4xl mx-auto leading-relaxed mb-16">
                        El pavimento de mosaico es el suelo del Templo masónico, compuesto por losetas blancas y negras dispuestas en forma de tablero de ajedrez. Representa la dualidad de la existencia: el bien y el mal, la luz y la sombra, la alegría y el dolor.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="#significado" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm">
                            <span class="material-symbols-outlined">auto_stories</span>
                            <span>Descubrir Significado</span>
                        </a>
                        <a href="index.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all">
                            <span class="material-symbols-outlined">home</span>
                            <span>Volver al Inicio</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Significado Section -->
        <section id="significado" class="py-24 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-6xl">
                <div class="text-center mb-16">
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">El Significado Profundo</h2>
                    <p class="text-gray-400 text-lg max-w-3xl mx-auto">Cada loseta representa una faceta de la experiencia humana</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
                    <!-- Loseta Blanca -->
                    <div class="card-hover bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-sm border border-white/20 rounded-2xl p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-20 h-20 rounded-xl bg-white/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-5xl">light_mode</span>
                            </div>
                            <div>
                                <h3 class="text-white font-cinzel text-2xl font-bold">Loseta Blanca</h3>
                                <p class="text-gray-400 text-sm">Principio Activo</p>
                            </div>
                        </div>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gold-400 text-xl mt-0.5">check_circle</span>
                                <span>La luz que ilumina nuestro camino</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gold-400 text-xl mt-0.5">check_circle</span>
                                <span>La alegría de los momentos felices</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gold-400 text-xl mt-0.5">check_circle</span>
                                <span>El bien que practicamos hacia otros</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gold-400 text-xl mt-0.5">check_circle</span>
                                <span>El conocimiento que adquirimos</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Loseta Negra -->
                    <div class="card-hover bg-gradient-to-br from-black/80 to-black/40 backdrop-blur-sm border border-gray-700 rounded-2xl p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-20 h-20 rounded-xl bg-black/40 border border-gray-600 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gray-400 text-5xl">dark_mode</span>
                            </div>
                            <div>
                                <h3 class="text-gray-300 font-cinzel text-2xl font-bold">Loseta Negra</h3>
                                <p class="text-gray-400 text-sm">Principio Pasivo</p>
                            </div>
                        </div>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gray-400 text-xl mt-0.5">circle</span>
                                <span>La sombra que nos hace fuertes</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gray-400 text-xl mt-0.5">circle</span>
                                <span>El dolor que nos enseña crecimiento</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gray-400 text-xl mt-0.5">circle</span>
                                <span>El mal que debemos combatir</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-gray-400 text-xl mt-0.5">circle</span>
                                <span>La ignorancia que superamos</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Enseñanza -->
                <div class="bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 md:p-12">
                    <div class="text-center mb-8">
                        <span class="material-symbols-outlined text-gold-400 text-6xl mb-6">balance</span>
                        <h3 class="text-gold-400 font-cinzel text-2xl md:text-3xl font-bold mb-4">La Enseñanza del Equilibrio</h3>
                    </div>
                    <p class="text-gray-300 text-lg leading-relaxed max-w-4xl mx-auto text-center">
                        El masón aprende a caminar sobre el pavimento de mosaico sin dejarse dominar ni por la blancura deslumbrante del éxito, ni por la negrura abismal del fracaso. Ambos son necesarios, ambos son complementarios. El verdadero sabio encuentra el equilibrio en el centro, donde la luz y la sombra se encuentran en armonía perfecta.
                    </p>
                </div>
            </div>
        </section>

        <!-- Simbología Section -->
        <section class="py-24 px-6">
            <div class="container mx-auto max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">Simbología Relacionada</h2>
                    <p class="text-gray-400 text-lg">Otros símbolos que complementan el pavimento</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Columnas -->
                    <a href="../las_columnas_del_templo/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">balcony</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Las Columnas</h3>
                        <p class="text-gray-400 text-sm">Boaz y Jachin flanquean la entrada del Templo</p>
                    </a>

                    <!-- Delta -->
                    <a href="../el_delta_luminoso/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">light_mode</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Delta Luminoso</h3>
                        <p class="text-gray-400 text-sm">La luz divina que todo lo observa</p>
                    </a>

                    <!-- Estrella -->
                    <a href="../la_estrella_flam_gera/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">star</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Estrella Flamenante</h3>
                        <p class="text-gray-400 text-sm">El iniciado que trasciende la dualidad</p>
                    </a>
                </div>

                <!-- Volver al Inicio Button - Grande y Centrado -->
                <div class="text-center mt-16">
                    <a href="index.php" class="btn-gold inline-flex items-center gap-3 px-10 py-5 rounded-xl text-gold-400 font-semibold text-base shadow-[0_0_40px_rgba(244,192,37,0.3)] hover:shadow-[0_0_60px_rgba(244,192,37,0.5)] transition-all">
                        <span class="material-symbols-outlined text-2xl">home</span>
                        <span>Volver a la Página Principal</span>
                    </a>
                    <p class="text-gray-500 text-sm mt-4">Regresa al portal principal para explorar más símbolos</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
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
