<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Templo Masónico - Caballeros de los Andes Nro. 181</title>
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
        
        /* Columnas 3D */
        .columna {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 50%, #0a0a0a 100%);
            border: 2px solid rgba(244, 192, 37, 0.3);
            box-shadow: 0 0 40px rgba(244, 192, 37, 0.2), inset 0 0 60px rgba(0, 0, 0, 0.8);
        }
        
        /* Yape QR */
        .qr-container {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1) 0%, rgba(124, 58, 237, 0.05) 100%);
            border: 2px solid rgba(124, 58, 237, 0.3);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #f4c025 0%, #c99b1a 100%); border-radius: 4px; }
    </style>
</head>
<body class="bg-black text-white overflow-x-hidden">
    <!-- Background -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[900px] border border-gold-400/10 rounded-full animate-spin-slow opacity-20"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[700px] border border-gold-400/15 rounded-full animate-spin-slow opacity-30" style="animation-direction: reverse;"></div>
    </div>

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-xl border-b border-gold-400/10">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center gap-4">
                    <div class="w-12 h-12 relative">
                        <div class="absolute inset-0 bg-gold-400/20 rounded-full blur-lg animate-pulse-slow"></div>
                        <img src="logo/logom.png" alt="Logo" class="w-full h-full object-contain relative z-10" style="filter: drop-shadow(0 0 10px rgba(244, 192, 37, 0.5));" />
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-white font-cinzel text-lg font-bold tracking-wider">EL TEMPLO MASÓNICO</h1>
                        <p class="text-gold-400/70 text-xs tracking-[0.2em]">RECORRIDO VIRTUAL</p>
                    </div>
                </a>
                <a href="index.php" class="btn-gold inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-gold-400 font-semibold text-sm border border-gold-400/40 hover:bg-gold-400/10 transition-all">
                    <span class="material-symbols-outlined">arrow_back</span>
                    <span>Volver</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 pt-24">
        <!-- Hero Section -->
        <section class="py-20 px-6">
            <div class="container mx-auto max-w-6xl text-center">
                <div class="inline-flex items-center gap-2 px-6 py-3 mb-8 border border-gold-400/30 rounded-full bg-gold-400/5 animate-float">
                    <span class="material-symbols-outlined text-gold-400 text-xl">temple_hindu</span>
                    <span class="text-gold-400 text-xs font-semibold tracking-wider">RECORRIDO VIRTUAL</span>
                </div>
                
                <h1 class="text-white font-cinzel text-4xl md:text-6xl font-bold mb-6 gold-glow">
                    El Templo Masónico
                </h1>
                
                <p class="text-gray-400 text-lg md:text-xl max-w-3xl mx-auto mb-12 leading-relaxed">
                    "El templo masónico no es solo un edificio, es un espacio sagrado donde la geometría sagrada y el simbolismo se unen para elevar el espíritu"
                </p>
                
                <div class="flex items-center justify-center gap-4 mb-12">
                    <div class="w-24 h-px bg-gradient-to-r from-transparent to-gold-400/50"></div>
                    <span class="material-symbols-outlined text-gold-400 text-3xl">gavel</span>
                    <div class="w-24 h-px bg-gradient-to-l from-transparent to-gold-400/50"></div>
                </div>
            </div>
        </section>

        <!-- Las Columnas Section -->
        <section class="py-20 px-6 bg-gradient-to-b from-black via-gold-400/5 to-black border-y border-gold-400/10">
            <div class="container mx-auto max-w-6xl">
                <div class="text-center mb-16">
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">Las Columnas del Templo</h2>
                    <p class="text-gray-400 text-lg">Boaz y Jachin - Fuerza y Estabilidad</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <!-- Columna Boaz -->
                    <div class="columna rounded-2xl p-8 relative overflow-hidden group">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-32 bg-gold-400/10 rounded-full blur-3xl group-hover:bg-gold-400/20 transition-all"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-gold-400 text-4xl">balcony</span>
                                </div>
                                <div>
                                    <h3 class="text-gold-400 font-cinzel text-2xl font-bold">BOAZ</h3>
                                    <p class="text-gray-400 text-sm">"En Él hay Fortaleza"</p>
                                </div>
                            </div>
                            <p class="text-gray-300 leading-relaxed mb-6">
                                Situada a la izquierda del portal del Templo, representa el principio pasivo, la noche, la fuerza latente. Es la base sobre la cual se construye la voluntad del iniciado. Simboliza la fuerza que sostiene la obra masónica.
                            </p>
                            <div class="flex items-center gap-3 text-gold-400/70 text-sm">
                                <span class="material-symbols-outlined">location_on</span>
                                <span>Lado Norte del Templo</span>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Jachin -->
                    <div class="columna rounded-2xl p-8 relative overflow-hidden group">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-32 bg-gold-400/10 rounded-full blur-3xl group-hover:bg-gold-400/20 transition-all"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-gold-400 text-4xl">account_balance</span>
                                </div>
                                <div>
                                    <h3 class="text-gold-400 font-cinzel text-2xl font-bold">JACHIN</h3>
                                    <p class="text-gray-400 text-sm">"Él Establecerá"</p>
                                </div>
                            </div>
                            <p class="text-gray-300 leading-relaxed mb-6">
                                Situada a la derecha del portal, representa el principio activo, la luz, la justicia. Simboliza que Dios establecerá su casa en Israel. Representa la estabilidad y la permanencia de la institución masónica.
                            </p>
                            <div class="flex items-center gap-3 text-gold-400/70 text-sm">
                                <span class="material-symbols-outlined">location_on</span>
                                <span>Lado Sur del Templo</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Significado -->
                <div class="mt-16 bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8">
                    <div class="text-center mb-8">
                        <span class="material-symbols-outlined text-gold-400 text-5xl mb-4">balance</span>
                        <h3 class="text-gold-400 font-cinzel text-2xl font-bold mb-4">El Equilibrio entre los Extremos</h3>
                    </div>
                    <p class="text-gray-300 text-center leading-relaxed max-w-4xl mx-auto">
                        Las dos columnas representan la dualidad del universo: activo y pasivo, luz y sombra, masculino y femenino. El masón debe aprender a caminar entre ellas, encontrando el camino del equilibrio y la armonía. Juntas sostienen el pórtico que da entrada al Templo de la Sabiduría.
                    </p>
                </div>
            </div>
        </section>

        <!-- Elementos del Templo Section -->
        <section class="py-20 px-6">
            <div class="container mx-auto max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-gold-400 font-cinzel text-3xl md:text-5xl font-bold mb-6">Elementos Sagrados del Templo</h2>
                    <p class="text-gray-400 text-lg">Cada elemento tiene un significado profundo en la tradición masónica</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- El Ara -->
                    <a href="stitch_masonic_lodge_landing_page/el_ara_y_las_tres_grandes_luces/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">temple_hindu</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">El Ara</h3>
                        <p class="text-gray-400 text-sm">Altar sagrado donde se depositan las ofrendas y se realizan los juramentos</p>
                    </a>

                    <!-- Pavimento -->
                    <a href="stitch_masonic_lodge_landing_page/el_pavimento_de_mosaico/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">grid_4x4</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Pavimento de Mosaico</h3>
                        <p class="text-gray-400 text-sm">Suelo de losetas blancas y negras que representa la dualidad de la existencia</p>
                    </a>

                    <!-- Delta -->
                    <a href="stitch_masonic_lodge_landing_page/el_delta_luminoso/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">light_mode</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Delta Luminoso</h3>
                        <p class="text-gray-400 text-sm">El triángulo con el ojo que todo lo ve, símbolo del G.A.D.U.</p>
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
                        <p class="text-gray-400 text-sm">Estrella de cinco puntas que representa al iniciado iluminado</p>
                    </a>

                    <!-- Cámara de Reflexión -->
                    <a href="stitch_masonic_lodge_landing_page/c_mara_de_reflexi_n_oro_y_negro/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">dark_mode</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">Cámara de Reflexión</h3>
                        <p class="text-gray-400 text-sm">Lugar de recogimiento donde el candidato enfrenta sus miedos</p>
                    </a>

                    <!-- G.A.D.U. -->
                    <a href="stitch_masonic_lodge_landing_page/gran_arquitecto_del_universo/code.html" class="card-hover bg-black/50 backdrop-blur-sm border border-gold-400/10 rounded-2xl p-8 block">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 rounded-xl bg-gold-400/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gold-400 text-4xl">auto_stories</span>
                            </div>
                            <span class="material-symbols-outlined text-gold-400/40 text-3xl">arrow_forward</span>
                        </div>
                        <h3 class="text-gold-400 font-cinzel text-xl font-bold mb-3">G.A.D.U.</h3>
                        <p class="text-gray-400 text-sm">Gran Arquitecto del Universo, principio creador universal</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- Yape Section -->
        <section class="py-20 px-6 bg-gradient-to-b from-black via-purple-900/5 to-black border-y border-purple-500/10">
            <div class="container mx-auto max-w-4xl">
                <div class="text-center mb-12">
                    <div class="inline-flex items-center gap-2 px-6 py-3 mb-6 border border-purple-500/30 rounded-full bg-purple-500/5">
                        <span class="material-symbols-outlined text-purple-400 text-xl">volunteer_activism</span>
                        <span class="text-purple-400 text-xs font-semibold tracking-wider">APORTES AL TEMPLO</span>
                    </div>
                    <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">Aportes vía Yape</h2>
                    <p class="text-gray-400 text-lg">Contribuye al sostenimiento de nuestro Templo</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <!-- QR Yape -->
                    <div class="qr-container rounded-2xl p-8">
                        <div class="aspect-square bg-white rounded-xl p-4 mb-6">
                            <img src="stitch_masonic_lodge_landing_page/pasarela_de_aportes_yape/code.html" alt="QR Yape" class="w-full h-full object-contain" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg'" />
                        </div>
                        <p class="text-purple-400 text-center text-sm font-semibold mb-2">Escanea para yapear</p>
                        <p class="text-gray-400 text-center text-xs">Aceptamos todos los bancos</p>
                    </div>

                    <!-- Info -->
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-purple-400 text-3xl">payments</span>
                            </div>
                            <div>
                                <h3 class="text-white font-bold mb-2">Aportes Voluntarios</h3>
                                <p class="text-gray-400 text-sm">Tu contribución ayuda al mantenimiento del Templo y las actividades de la Logia.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-purple-400 text-3xl">security</span>
                            </div>
                            <div>
                                <h3 class="text-white font-bold mb-2">100% Seguro</h3>
                                <p class="text-gray-400 text-sm">Yape es una plataforma segura del BCP. Tu transacción está protegida.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-purple-400 text-3xl">receipt_long</span>
                            </div>
                            <div>
                                <h3 class="text-white font-bold mb-2">Comprobante</h3>
                                <p class="text-gray-400 text-sm">Envía tu comprobante al tesorero para el registro correspondiente.</p>
                            </div>
                        </div>

                        <a href="stitch_masonic_lodge_landing_page/pasarela_de_aportes_yape/code.html" class="btn-gold inline-flex items-center gap-2 px-6 py-3 rounded-lg text-gold-400 font-semibold text-sm w-full justify-center border border-gold-400/40 hover:bg-gold-400/10 transition-all">
                            <span class="material-symbols-outlined">qr_code</span>
                            <span>Ver Pasarela Completa</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 px-6">
            <div class="container mx-auto max-w-4xl text-center">
                <div class="w-24 h-24 mx-auto mb-8 relative">
                    <div class="absolute inset-0 bg-gold-400/20 rounded-full blur-2xl animate-pulse-slow"></div>
                    <img src="logo/logom.png" alt="Logo" class="w-full h-full object-contain relative z-10" style="filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.5));" />
                </div>
                <h2 class="text-white font-cinzel text-3xl md:text-5xl font-bold mb-6">¿Deseas Profundizar?</h2>
                <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
                    Explora cada elemento del templo masónico y descubre los misterios que esconden.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="index.php" class="btn-gold inline-flex items-center gap-2 px-8 py-4 rounded-lg text-gold-400 font-semibold text-sm w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">home</span>
                        <span>Volver al Inicio</span>
                    </a>
                    <a href="#inicio" class="inline-flex items-center gap-2 px-8 py-4 rounded-lg border border-gold-400/40 text-gold-400 font-semibold text-sm hover:bg-gold-400/5 transition-all w-full sm:w-auto justify-center">
                        <span class="material-symbols-outlined">refresh</span>
                        <span>Reiniciar Recorrido</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-gold-400/10 bg-black/80 backdrop-blur-xl py-12 px-6">
        <div class="container mx-auto max-w-6xl text-center">
            <p class="text-gold-400/50 text-xs tracking-[0.3em] uppercase mb-4">A:. L:. G:. D:. G:. A:. D:. U:.</p>
            <p class="text-gray-700 text-xs">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
        </div>
    </footer>

    <style>
        .btn-gold {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%);
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.3) 0%, rgba(244, 192, 37, 0.1) 100%);
            border-color: rgba(244, 192, 37, 0.6);
            box-shadow: 0 0 30px rgba(244, 192, 37, 0.4);
            transform: translateY(-2px);
        }
    </style>
</body>
</html>
