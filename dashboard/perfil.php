<?php
require_once '../config/config.php';
requireAuth();

$user = getCurrentUser();
$db = Database::getInstance()->getConnection();

$pageTitle = 'Mi Perfil';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#f4c025",
                        "cyber-black": "#000000",
                    },
                    fontFamily: {
                        cyber: ["Orbitron", "sans-serif"],
                        tech: ["Rajdhani", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        body { background-color: #000000; }
        .sacred-glow { text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4); }
        .masonic-watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 800px; height: 800px; opacity: 0.05; pointer-events: none; z-index: 0; }
        .cyber-card { background: linear-gradient(135deg, rgba(10, 10, 15, 0.9) 0%, rgba(5, 5, 5, 0.95) 100%); backdrop-filter: blur(20px); border: 1px solid rgba(244, 192, 37, 0.15); border-radius: 1rem; box-shadow: 0 0 40px rgba(244, 192, 37, 0.05); }
        .masonic-logo-glow { filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.7)); }
        .masonic-logo-circle { clip-path: circle(50% at 50% 50%); }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex flex-col relative overflow-hidden">
    <!-- Masonic Watermark -->
    <div class="masonic-watermark">
        <img src="../logo/logom.png" alt="" class="w-full h-full object-contain" />
    </div>
    
    <!-- Background -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent"></div>
    </div>

    <!-- Header -->
    <header class="relative z-50 border-b border-primary/10 bg-black/50 backdrop-blur-xl">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="size-14 relative">
                        <div class="absolute inset-0 bg-primary/15 rounded-full blur-xl animate-pulse-slow"></div>
                        <img alt="Logo Masónico" class="w-full h-full object-cover masonic-logo-circle masonic-logo-glow" src="../logo/logom.png" />
                    </div>
                    <div>
                        <h1 class="text-slate-100 text-lg md:text-xl font-bold font-cyber tracking-widest uppercase sacred-glow">Mi Perfil</h1>
                        <p class="text-primary/60 text-[10px] tracking-[0.3em] uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="../simbolismo.php" class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-sm">auto_stories</span>
                        <span class="text-sm font-medium text-primary">Simbolismo</span>
                    </a>
                    <a href="../auth/logout.php" class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition-colors">
                        <span class="material-symbols-outlined text-red-400 text-sm">logout</span>
                        <span class="text-sm font-medium text-red-400 hidden md:inline">Salir</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 relative z-10 py-12 px-4">
        <div class="container mx-auto max-w-4xl">
            <!-- Profile Card -->
            <div class="cyber-card p-8 md:p-12 mb-8">
                <div class="flex flex-col md:flex-row items-center gap-8 mb-8">
                    <!-- Avatar -->
                    <div class="relative">
                        <div class="absolute inset-0 bg-primary/20 rounded-full blur-2xl animate-pulse-slow"></div>
                        <div class="relative size-32 rounded-full bg-primary/20 border-2 border-primary/40 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-6xl">account_circle</span>
                        </div>
                    </div>
                    
                    <!-- Info -->
                    <div class="text-center md:text-left flex-1">
                        <h2 class="text-2xl md:text-3xl font-bold font-cyber text-primary sacred-glow mb-2"><?php echo sanitize($user['nombre_masónico']); ?></h2>
                        <p class="text-slate-400 text-lg mb-4"><?php echo sanitize($user['nombre_completo']); ?></p>
                        <div class="flex flex-wrap justify-center md:justify-start gap-3">
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-sm">workspace_premium</span>
                                <span class="text-primary text-sm font-bold uppercase"><?php echo sanitize($user['grado_masónico']); ?></span>
                            </span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-500/10 border border-green-500/20">
                                <span class="material-symbols-outlined text-green-400 text-sm">check_circle</span>
                                <span class="text-green-400 text-sm font-bold uppercase"><?php echo sanitize($user['estado']); ?></span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 rounded-xl bg-primary/5 border border-primary/10">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="material-symbols-outlined text-primary text-xl">mail</span>
                            <span class="text-slate-400 text-xs uppercase tracking-wider">Email</span>
                        </div>
                        <p class="text-slate-200 font-medium"><?php echo sanitize($user['email']); ?></p>
                    </div>

                    <div class="p-4 rounded-xl bg-primary/5 border border-primary/10">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="material-symbols-outlined text-primary text-xl">temple_hindu</span>
                            <span class="text-slate-400 text-xs uppercase tracking-wider">Logia</span>
                        </div>
                        <p class="text-slate-200 font-medium">Caballeros de los Andes Nro. 181</p>
                    </div>

                    <div class="p-4 rounded-xl bg-primary/5 border border-primary/10">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="material-symbols-outlined text-primary text-xl">event</span>
                            <span class="text-slate-400 text-xs uppercase tracking-wider">Fecha de Iniciación</span>
                        </div>
                        <p class="text-slate-200 font-medium"><?php echo $user['fecha_iniciacion'] ? formatDate($user['fecha_iniciacion']) : 'No registrada'; ?></p>
                    </div>

                    <div class="p-4 rounded-xl bg-primary/5 border border-primary/10">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="material-symbols-outlined text-primary text-xl">work</span>
                            <span class="text-slate-400 text-xs uppercase tracking-wider">Ocupación</span>
                        </div>
                        <p class="text-slate-200 font-medium"><?php echo sanitize($user['ocupacion'] ?? 'No registrada'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="../simbolismo.php" class="cyber-card p-6 card-hover block group">
                    <div class="flex items-center gap-4">
                        <div class="size-14 rounded-xl bg-primary/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-primary text-4xl">auto_stories</span>
                        </div>
                        <div>
                            <h3 class="text-primary font-bold text-lg mb-1">Estudiar Simbolismo</h3>
                            <p class="text-slate-400 text-sm">Accede a las enseñanzas masónicas</p>
                        </div>
                    </div>
                </a>

                <a href="../auth/logout.php" class="cyber-card p-6 card-hover block group">
                    <div class="flex items-center gap-4">
                        <div class="size-14 rounded-xl bg-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-red-400 text-4xl">logout</span>
                        </div>
                        <div>
                            <h3 class="text-red-400 font-bold text-lg mb-1">Cerrar Sesión</h3>
                            <p class="text-slate-400 text-sm">Salir del sistema</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Info Box -->
            <div class="mt-8 p-6 rounded-xl bg-blue-500/10 border border-blue-500/20">
                <div class="flex items-start gap-4">
                    <span class="material-symbols-outlined text-blue-400 text-3xl">info</span>
                    <div>
                        <h3 class="text-blue-400 font-bold mb-2">Información para <?php echo sanitize($user['grado_masónico']); ?>s</h3>
                        <p class="text-slate-300 text-sm mb-4">
                            Como <?php echo strtolower(sanitize($user['grado_masónico'])); ?>, tienes acceso a:
                        </p>
                        <ul class="text-slate-400 text-sm space-y-2">
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-400 text-sm">check</span>
                                <span>Estudiar el simbolismo de los primeros grados</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-400 text-sm">check</span>
                                <span>Ver tu perfil masónico</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-400 text-sm">check</span>
                                <span>Acceder a las agendas de tenidas</span>
                            </li>
                        </ul>
                        <?php if ($user['grado_masónico'] === 'Aprendiz'): ?>
                        <p class="text-blue-400 text-xs mt-4 italic">
                            💡 Para avanzar a Compañero, consulta con tu Venerable Maestro sobre los trabajos requeridos.
                        </p>
                        <?php elseif ($user['grado_masónico'] === 'Compañero'): ?>
                        <p class="text-blue-400 text-xs mt-4 italic">
                            💡 Para avanzar a Maestro, continúa con el estudio de los viajes y las artes liberales.
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-primary/10 bg-black/80 backdrop-blur-xl py-8 px-4">
        <div class="container mx-auto max-w-4xl text-center">
            <p class="text-primary/40 text-xs tracking-[0.3em] uppercase">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
            <p class="text-primary/30 text-xs tracking-widest uppercase mt-2">A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.</p>
        </div>
    </footer>
</body>
</html>
