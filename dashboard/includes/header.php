<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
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
                        "primary-light": "#ffd740",
                        "cyber-black": "#000000",
                        "deep-space": "#050505",
                    },
                    fontFamily: {
                        cyber: ["Orbitron", "sans-serif"],
                        tech: ["Rajdhani", "sans-serif"]
                    },
                    animation: {
                        "pulse-slow": "pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite",
                        "rotate-slow": "rotate 40s linear infinite",
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        body { background-color: #000000; }
        .sacred-glow { text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4); }
        .masonic-watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 700px; height: 700px; opacity: 0.05; pointer-events: none; z-index: 0; }
        .cyber-card { background: linear-gradient(135deg, rgba(10, 10, 15, 0.9) 0%, rgba(5, 5, 5, 0.95) 100%); backdrop-filter: blur(20px); border: 1px solid rgba(244, 192, 37, 0.15); border-radius: 1rem; box-shadow: 0 0 40px rgba(244, 192, 37, 0.05); }
        .sidebar-link { transition: all 0.3s ease; }
        .sidebar-link:hover { background: rgba(244, 192, 37, 0.1); border-left-color: #f4c025; }
        .sidebar-link.active { background: rgba(244, 192, 37, 0.15); border-left-color: #f4c025; }
        .masonic-logo-glow { filter: drop-shadow(0 0 20px rgba(244, 192, 37, 0.7)); }
        .masonic-logo-circle { clip-path: circle(50% at 50% 50%); }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.5); }
        ::-webkit-scrollbar-thumb { background: rgba(244, 192, 37, 0.3); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(244, 192, 37, 0.5); }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex relative overflow-hidden">
    <!-- Masonic Watermark -->
    <div class="masonic-watermark">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg" alt="" class="w-full h-full object-contain" />
    </div>
    
    <!-- Background -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[900px] h-[900px] border border-primary/5 rounded-full animate-rotate-slow"></div>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="w-72 fixed inset-y-0 left-0 z-40 cyber-card border-r border-primary/10 rounded-r-3xl m-4 hidden lg:flex flex-col">
        <!-- Logo -->
        <div class="p-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="size-12 relative">
                    <div class="absolute inset-0 bg-primary/15 rounded-full blur-xl animate-pulse-slow"></div>
                    <img alt="Logo Masónico" class="w-full h-full object-cover masonic-logo-circle masonic-logo-glow" src="../logo/logom.png" />
                </div>
                <div>
                    <h1 class="text-slate-100 text-xs font-bold font-cyber tracking-wider uppercase sacred-glow">Caballeros de los Andes</h1>
                    <p class="text-primary/60 text-[8px] tracking-[0.2em] uppercase">Nro. 181</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-6 space-y-1 overflow-y-auto">
            <p class="px-6 text-[9px] uppercase tracking-wider text-slate-500 font-cyber mb-2 mt-2">Administración</p>

            <a href="index.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                <span class="material-symbols-outlined text-primary text-xl">dashboard</span>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a href="members.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent <?php echo basename($_SERVER['PHP_SELF']) === 'members.php' ? 'active' : ''; ?>">
                <span class="material-symbols-outlined text-primary text-xl">people</span>
                <span class="text-sm font-medium">Miembros</span>
            </a>

            <a href="activity-log.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent <?php echo basename($_SERVER['PHP_SELF']) === 'activity-log.php' ? 'active' : ''; ?>">
                <span class="material-symbols-outlined text-primary text-xl">history</span>
                <span class="text-sm font-medium">Actividad</span>
            </a>

            <div class="border-t border-primary/10 my-4"></div>
            <p class="px-6 text-[9px] uppercase tracking-wider text-slate-500 font-cyber mb-2">Enlaces Rápidos</p>

            <a href="/index.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent">
                <span class="material-symbols-outlined text-primary text-xl">public</span>
                <span class="text-sm font-medium">Portal Público</span>
            </a>
            <a href="/simbolismo.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent">
                <span class="material-symbols-outlined text-primary text-xl">auto_stories</span>
                <span class="text-sm font-medium">Simbolismo</span>
            </a>
            <a href="/auth/logout.php" class="sidebar-link flex items-center gap-3 px-6 py-3 border-l-2 border-transparent hover:border-red-500 hover:bg-red-500/10">
                <span class="material-symbols-outlined text-red-400 text-xl">logout</span>
                <span class="text-sm font-medium text-red-400">Cerrar Sesión</span>
            </a>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-primary/10">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-primary/5 border border-primary/10">
                <div class="size-10 rounded-full bg-primary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-lg">account_circle</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-slate-200 text-sm font-medium truncate"><?php echo sanitize($user['nombre_masónico']); ?></p>
                    <p class="text-slate-500 text-xs truncate"><?php echo sanitize($user['grado_masónico']); ?></p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 lg:ml-72 flex flex-col min-h-screen relative z-10">
        <!-- Top Bar -->
        <header class="cyber-card border-b border-primary/10 rounded-b-3xl m-4 mb-0 mt-4">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile menu button -->
                <button class="lg:hidden text-primary" onclick="toggleSidebar()">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
                
                <!-- Breadcrumb -->
                <div class="hidden md:flex items-center gap-2 text-sm text-slate-400">
                    <span class="material-symbols-outlined text-sm">home</span>
                    <span>/</span>
                    <span class="text-primary"><?php echo $pageTitle ?? 'Dashboard'; ?></span>
                </div>
                
                <!-- Right side -->
                <div class="flex items-center gap-4 ml-auto">
                    <!-- Notifications -->
                    <button class="relative p-2 text-primary/70 hover:text-primary transition-colors" title="Notificaciones">
                        <span class="material-symbols-outlined text-xl">notifications</span>
                        <span class="absolute top-1 right-1 size-2 bg-primary rounded-full"></span>
                    </button>
                    
                    <!-- Settings -->
                    <button class="p-2 text-primary/70 hover:text-primary transition-colors" title="Configuración">
                        <span class="material-symbols-outlined text-xl">settings</span>
                    </button>
                    
                    <!-- Logout -->
                    <a href="../auth/logout.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition-colors">
                        <span class="material-symbols-outlined text-red-400 text-sm">logout</span>
                        <span class="text-sm font-medium text-red-400 hidden sm:inline">Salir</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 relative">
