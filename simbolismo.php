<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simbolismo Masónico - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#f4c025",
                        "primary-light": "#ffd740",
                        "cyber-black": "#000000",
                        "neon-blue": "#00d9ff",
                    },
                    fontFamily: {
                        cyber: ["Orbitron", "sans-serif"],
                        tech: ["Rajdhani", "sans-serif"],
                        sacred: ["Playfair Display", "serif"]
                    },
                    animation: {
                        "pulse-slow": "pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite",
                        "rotate-slow": "rotate 40s linear infinite",
                        "float": "float 6s ease-in-out infinite",
                        "twinkle": "twinkle 2s ease-in-out infinite",
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes twinkle { 0%, 100% { opacity: 0.3; } 50% { opacity: 1; } }
        body { background-color: #000000; }
        .sacred-glow { text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4); }
        .cyber-glow { text-shadow: 0 0 10px rgba(0, 217, 255, 0.8), 0 0 20px rgba(0, 217, 255, 0.5); }
        .masonic-watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 800px; height: 800px; opacity: 0.05; pointer-events: none; z-index: 0; }
        .cyber-card { background: linear-gradient(135deg, rgba(10, 10, 15, 0.9) 0%, rgba(5, 5, 5, 0.95) 100%); backdrop-filter: blur(20px); border: 1px solid rgba(244, 192, 37, 0.15); border-radius: 1rem; box-shadow: 0 0 40px rgba(244, 192, 37, 0.05); }
        .masonic-logo-glow { filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.7)); }
        .masonic-logo-circle { clip-path: circle(50% at 50% 50%); }
        .card-hover { transition: all 0.4s ease; }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 15px 50px rgba(244, 192, 37, 0.3); border-color: rgba(244, 192, 37, 0.5); }
        
        /* Snow Effect */
        .snowflake {
            position: fixed;
            top: -10px;
            color: rgba(244, 192, 37, 0.8);
            font-size: 1em;
            text-shadow: 0 0 5px rgba(244, 192, 37, 0.8);
            animation: fall linear forwards;
            z-index: 1;
            pointer-events: none;
        }
        @keyframes fall {
            to { transform: translateY(100vh) rotate(360deg); }
        }
        
        .temple-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex flex-col relative overflow-hidden">
    <!-- Temple Watermark -->
    <div class="temple-watermark" style="background-image: url('logo/logom.png');"></div>
    
    <!-- Masonic Watermark -->
    <div class="masonic-watermark">
        <img src="logo/logom.png" alt="" class="w-full h-full object-contain" />
    </div>
    
    <!-- Snow Container -->
    <div id="snowContainer" class="fixed inset-0 z-1 pointer-events-none"></div>
    
    <!-- Background -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-primary/5 via-neon-blue/3 to-transparent"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[900px] h-[900px] border border-primary/5 rounded-full animate-rotate-slow"></div>
        </div>
    </div>

    <!-- Header -->
    <header class="relative z-50 border-b border-primary/10 bg-black/50 backdrop-blur-xl">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center gap-4">
                    <div class="size-14 relative">
                        <div class="absolute inset-0 bg-primary/15 rounded-full blur-xl animate-pulse-slow"></div>
                        <img alt="Logo Masónico" class="w-full h-full object-cover masonic-logo-circle masonic-logo-glow" src="logo/logom.png" />
                    </div>
                    <div>
                        <h1 class="text-slate-100 text-lg md:text-xl font-bold font-cyber tracking-widest uppercase sacred-glow">Simbolismo Masónico</h1>
                        <p class="text-primary/60 text-[10px] tracking-[0.3em] uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
                    </div>
                </a>
                <a href="index.php" class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-sm">home</span>
                    <span class="text-sm font-medium text-primary">Volver al Inicio</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 relative z-10 py-12 px-4">
        <div class="container mx-auto max-w-7xl">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <div class="inline-block px-6 py-2 mb-6 border border-primary/30 rounded-full bg-primary/5 animate-float">
                    <span class="text-primary text-xs font-bold uppercase tracking-[0.3em]">Enseñanzas Sagradas</span>
                </div>
                <h1 class="text-primary font-sacred text-4xl md:text-6xl font-bold mb-6 sacred-glow">🏛️ Simbolismo Masónico</h1>
                <div class="w-48 h-px bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-6"></div>
                <p class="text-slate-400 text-lg md:text-xl italic max-w-3xl mx-auto">
                    "Cada símbolo es una llave que abre las puertas del conocimiento eterno"
                </p>
            </div>

            <!-- El Ara Sagrada -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="order-2 md:order-1">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-5xl">temple_hindu</span>
                                </div>
                                <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">El Ara Sagrada</h2>
                            </div>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed mb-6">
                                El Ara es el centro espiritual del Templo donde descansan las <span class="text-primary font-bold">Tres Grandes Luces</span>: 
                                el Volumen de la Ley Sagrada, la Escuadra y el Compás. Es el altar sagrado donde el tiempo profano 
                                se detiene para dar paso a lo eterno.
                            </p>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="text-center p-4 rounded-lg bg-primary/5 border border-primary/10">
                                    <span class="material-symbols-outlined text-primary text-3xl mb-2">auto_stories</span>
                                    <p class="text-primary text-xs font-bold uppercase">Volumen</p>
                                </div>
                                <div class="text-center p-4 rounded-lg bg-primary/5 border border-primary/10">
                                    <span class="material-symbols-outlined text-primary text-3xl mb-2">square_foot</span>
                                    <p class="text-primary text-xs font-bold uppercase">Escuadra</p>
                                </div>
                                <div class="text-center p-4 rounded-lg bg-primary/5 border border-primary/10">
                                    <span class="material-symbols-outlined text-primary text-3xl mb-2">architecture</span>
                                    <p class="text-primary text-xs font-bold uppercase">Compás</p>
                                </div>
                            </div>
                        </div>
                        <div class="order-1 md:order-2 flex justify-center">
                            <div class="relative w-64 h-64">
                                <div class="absolute inset-0 bg-primary/10 rounded-full blur-3xl animate-pulse-slow"></div>
                                <div class="relative w-full h-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-9xl sacred-glow">temple_hindu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Las Columnas -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="flex justify-center">
                            <div class="relative w-64 h-64">
                                <div class="absolute inset-0 bg-primary/10 rounded-full blur-3xl animate-pulse-slow"></div>
                                <div class="relative w-full h-full flex items-center justify-center gap-8">
                                    <div class="w-16 h-48 bg-gradient-to-b from-primary/40 via-primary/10 to-primary/60 border-x border-primary/30 flex items-center justify-center sacred-glow">
                                        <span class="text-5xl font-bold text-primary">B</span>
                                    </div>
                                    <div class="w-16 h-48 bg-gradient-to-b from-primary/40 via-primary/10 to-primary/60 border-x border-primary/30 flex items-center justify-center sacred-glow">
                                        <span class="text-5xl font-bold text-primary">J</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-5xl">balcony</span>
                                </div>
                                <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">Las Columnas</h2>
                            </div>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed mb-6">
                                <span class="text-primary font-bold">Boaz</span> (Fuerza) y <span class="text-primary font-bold">Jachin</span> (Estabilidad) 
                                marcan el umbral entre lo profano y lo sagrado. Son los pilares gemelos que sostienen el concepto del Mundo Dual.
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-lg bg-blue-500/10 border border-blue-500/20">
                                    <h3 class="text-blue-400 font-bold mb-2">Boaz - Fuerza</h3>
                                    <p class="text-slate-400 text-sm">Principio pasivo, la noche, la fuerza latente</p>
                                </div>
                                <div class="p-4 rounded-lg bg-yellow-500/10 border border-yellow-500/20">
                                    <h3 class="text-yellow-400 font-bold mb-2">Jachin - Estabilidad</h3>
                                    <p class="text-slate-400 text-sm">Principio activo, la luz, la justicia divina</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Delta Luminoso -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="order-2 md:order-1">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-5xl">light_mode</span>
                                </div>
                                <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">Delta Luminoso</h2>
                            </div>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed mb-6">
                                El triángulo sagrado con el <span class="text-primary font-bold">Ojo que todo lo ve</span>. 
                                Es el emblema del Gran Arquitecto del Universo, la Inteligencia Suprema que todo lo observa.
                                Sus rayos de gloria iluminan los misterios del espíritu.
                            </p>
                            <div class="p-6 rounded-xl bg-primary/5 border border-primary/10">
                                <p class="text-primary italic text-center">"La luz que disipa las tinieblas de la ignorancia"</p>
                            </div>
                        </div>
                        <div class="order-1 md:order-2 flex justify-center">
                            <div class="relative w-64 h-64">
                                <div class="absolute inset-0 bg-primary/10 rounded-full blur-3xl animate-pulse-slow"></div>
                                <div class="relative w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <span class="material-symbols-outlined text-primary text-8xl sacred-glow block mb-2">light_mode</span>
                                        <span class="text-primary text-4xl font-bold">G.A.D.U.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Estrella Flamenante -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="flex justify-center">
                            <div class="relative w-64 h-64">
                                <div class="absolute inset-0 bg-primary/10 rounded-full blur-3xl animate-pulse-slow"></div>
                                <div class="relative w-full h-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-9xl sacred-glow animate-pulse">star</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-5xl">star</span>
                                </div>
                                <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">Estrella Flamenante</h2>
                            </div>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed mb-6">
                                La estrella de cinco puntas que representa al <span class="text-primary font-bold">iniciado iluminado</span> 
                                que camina hacia la perfección moral. Sus cinco puntas simbolizan los cinco sentidos perfeccionados.
                            </p>
                            <div class="flex gap-4">
                                <div class="flex-1 text-center p-4 rounded-lg bg-primary/5 border border-primary/10">
                                    <p class="text-primary text-2xl font-bold">5</p>
                                    <p class="text-slate-400 text-xs uppercase">Sentidos</p>
                                </div>
                                <div class="flex-1 text-center p-4 rounded-lg bg-primary/5 border border-primary/10">
                                    <p class="text-primary text-2xl font-bold">★</p>
                                    <p class="text-slate-400 text-xs uppercase">Pentas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pavimento de Mosaico -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="order-2 md:order-1">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-5xl">grid_4x4</span>
                                </div>
                                <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">Pavimento de Mosaico</h2>
                            </div>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed mb-6">
                                El suelo de losetas blancas y negras que simboliza la <span class="text-primary font-bold">dualidad de la existencia</span>: 
                                bien y mal, alegría y dolor, luz y sombra. El masón debe aprender a caminar sobre él con equilibrio.
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-lg bg-white/10 border border-white/20">
                                    <p class="text-white font-bold">Blanco</p>
                                    <p class="text-slate-400 text-xs">Luz, alegría, bien</p>
                                </div>
                                <div class="p-4 rounded-lg bg-black/50 border border-white/20">
                                    <p class="text-slate-300 font-bold">Negro</p>
                                    <p class="text-slate-400 text-xs">Sombra, dolor, mal</p>
                                </div>
                            </div>
                        </div>
                        <div class="order-1 md:order-2 flex justify-center">
                            <div class="grid grid-cols-4 gap-2 p-4 rounded-xl bg-primary/5 border border-primary/10">
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                                <div class="w-12 h-12 bg-black/80"></div>
                                <div class="w-12 h-12 bg-white/80"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Los Siete Viajes -->
            <section class="mb-20">
                <div class="cyber-card p-8 md:p-12 card-hover">
                    <div class="text-center mb-8">
                        <div class="flex items-center justify-center gap-4 mb-6">
                            <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-5xl">hiking</span>
                            </div>
                            <h2 class="text-primary font-cyber text-3xl font-bold uppercase sacred-glow">Los Siete Viajes</h2>
                        </div>
                        <p class="text-slate-300 text-lg italic max-w-3xl mx-auto">
                            El camino iniciático del Compañero a través de los siete metales y las siete artes liberales
                        </p>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">☾</div>
                            <p class="text-slate-300 text-sm font-bold">Plata</p>
                            <p class="text-slate-500 text-xs">Luna</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">☿</div>
                            <p class="text-slate-300 text-sm font-bold">Mercurio</p>
                            <p class="text-slate-500 text-xs">Mercurio</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">♀</div>
                            <p class="text-slate-300 text-sm font-bold">Cobre</p>
                            <p class="text-slate-500 text-xs">Venus</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">☉</div>
                            <p class="text-slate-300 text-sm font-bold">Oro</p>
                            <p class="text-slate-500 text-xs">Sol</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">♂</div>
                            <p class="text-slate-300 text-sm font-bold">Hierro</p>
                            <p class="text-slate-500 text-xs">Marte</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">♃</div>
                            <p class="text-slate-300 text-sm font-bold">Estaño</p>
                            <p class="text-slate-500 text-xs">Júpiter</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all">
                            <div class="text-primary text-3xl font-bold mb-2">♄</div>
                            <p class="text-slate-300 text-sm font-bold">Plomo</p>
                            <p class="text-slate-500 text-xs">Saturno</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Volver al Inicio -->
            <div class="text-center mt-12">
                <a href="../" class="inline-flex items-center gap-3 bg-primary text-black px-8 py-4 rounded-lg font-bold uppercase tracking-widest text-sm hover:bg-primary/90 transition-all shadow-[0_0_30px_rgba(244,192,37,0.3)]">
                    <span class="material-symbols-outlined">arrow_back</span>
                    <span>Volver al Portal Principal</span>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-primary/10 bg-black/80 backdrop-blur-xl py-12 px-4">
        <div class="container mx-auto max-w-5xl">
            <div class="flex flex-col items-center gap-6">
                <img alt="Logo Masónico" class="size-16 opacity-50 grayscale hover:grayscale-0 transition-all duration-700 masonic-logo-circle masonic-logo-glow" src="logo/logom.png" />
                <p class="text-primary/40 text-xs tracking-[0.3em] uppercase">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
                <p class="text-primary/30 text-xs tracking-widest uppercase">A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.</p>
            </div>
        </div>
    </footer>

    <script>
        // Snow Effect
        function createSnowflake() {
            const snowflake = document.createElement('div');
            snowflake.className = 'snowflake';
            snowflake.innerHTML = '✦';
            snowflake.style.left = Math.random() * 100 + 'vw';
            snowflake.style.animationDuration = (Math.random() * 3 + 2) + 's';
            snowflake.style.fontSize = (Math.random() * 10 + 10) + 'px';
            document.getElementById('snowContainer').appendChild(snowflake);
            
            setTimeout(() => {
                snowflake.remove();
            }, 5000);
        }
        
        setInterval(createSnowflake, 100);
    </script>
</body>
</html>
