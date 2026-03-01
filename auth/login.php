<?php
require_once '../config/config.php';
session_start();

// Si ya está logueado, redirigir al dashboard
if (isLoggedIn()) {
    redirect(APP_URL . '/dashboard/index.php');
}

$error = '';
$success = '';

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Por favor ingrese su correo electrónico y contraseña';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido';
    } else {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id, nombre_completo, nombre_masónico, email, password, grado_masónico, estado, avatar FROM miembros WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            if ($user['estado'] !== 'Activo') {
                $error = 'Su cuenta está inactiva o suspendida. Contacte al administrador.';
            } else {
                // Login exitoso
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['nombre_masónico'];
                $_SESSION['user_grado'] = $user['grado_masónico'];
                
                if ($remember) {
                    setcookie('remember_token', generateToken(32), time() + (30 * 24 * 60 * 60), '/');
                    setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/');
                }
                
                logActivity('LOGIN', 'Inicio de sesión exitoso');
                
                // Redirigir según el grado
                if ($user['grado_masónico'] === 'Maestro') {
                    redirect(APP_URL . '/dashboard/index.php');
                } else {
                    redirect(APP_URL . '/dashboard/perfil.php');
                }
            }
        } else {
            $error = 'Correo electrónico o contraseña incorrectos';
            logActivity('LOGIN_FAILED', "Intento fallido para email: $email");
        }
    }
}

// Verificar remember me
if (isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_email'])) {
    $email = $_COOKIE['remember_email'];
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, nombre_completo, nombre_masónico, email, grado_masónico, estado FROM miembros WHERE email = ? AND estado = 'Activo'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['nombre_masónico'];
        $_SESSION['user_grado'] = $user['grado_masónico'];
        
        // Redirigir según el grado
        if ($user['grado_masónico'] === 'Maestro') {
            redirect(APP_URL . '/dashboard/index.php');
        } else {
            redirect(APP_URL . '/dashboard/perfil.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Sagrado - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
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
                        "primary-dark": "#c99b1a",
                        "cyber-black": "#000000",
                        "neon-blue": "#00d9ff",
                        "deep-space": "#050505",
                    },
                    fontFamily: {
                        cyber: ["Orbitron", "sans-serif"],
                        tech: ["Rajdhani", "sans-serif"]
                    },
                    animation: {
                        "pulse-slow": "pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite",
                        "float": "float 6s ease-in-out infinite",
                        "rotate-slow": "rotate 40s linear infinite",
                        "rotate-reverse": "rotate 35s linear infinite reverse",
                        "glow": "glow 2s ease-in-out infinite alternate",
                        "flicker": "flicker 3s ease-in-out infinite",
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(244, 192, 37, 0.3), 0 0 40px rgba(244, 192, 37, 0.1); }
            to { box-shadow: 0 0 40px rgba(244, 192, 37, 0.6), 0 0 80px rgba(244, 192, 37, 0.3); }
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes flicker {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
            52% { opacity: 1; }
            54% { opacity: 0.9; }
        }
        
        body {
            background-color: #000000;
        }
        
        .cyber-glass {
            background: linear-gradient(135deg, rgba(5, 5, 5, 0.98) 0%, rgba(0, 0, 0, 0.99) 100%);
            backdrop-filter: blur(30px) saturate(200%);
            border: 1px solid rgba(244, 192, 37, 0.25);
            box-shadow: 0 0 80px rgba(244, 192, 37, 0.1), inset 0 0 100px rgba(0, 0, 0, 0.5);
        }
        
        .sacred-glow {
            text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4), 0 0 80px rgba(244, 192, 37, 0.2);
        }
        
        .masonic-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }
        
        /* Snow Effect */
        .snowflake {
            position: fixed;
            top: -10px;
            color: rgba(244, 192, 37, 0.7);
            font-size: 1em;
            text-shadow: 0 0 5px rgba(244, 192, 37, 0.7);
            animation: fall linear forwards;
            z-index: 1;
            pointer-events: none;
        }
        @keyframes fall {
            to { transform: translateY(100vh) rotate(360deg); }
        }
        
        /* Temple Watermark */
        .temple-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.06;
            pointer-events: none;
            z-index: 0;
        }
        
        .input-cyber {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 1px solid rgba(244, 192, 37, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: #f4c025 !important;
        }

        .input-cyber::placeholder {
            color: #666 !important;
        }

        .input-cyber:focus {
            border-color: #f4c025;
            box-shadow: 0 0 25px rgba(244, 192, 37, 0.4), inset 0 0 15px rgba(244, 192, 37, 0.05);
            outline: none;
            background: linear-gradient(135deg, #222 0%, #111 100%);
        }
        
        .btn-cyber {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%);
            border: 1px solid rgba(244, 192, 37, 0.4);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-cyber::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(244, 192, 37, 0.4), transparent);
            transition: left 0.6s ease;
        }
        
        .btn-cyber:hover::before {
            left: 100%;
        }
        
        .btn-cyber:hover {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.35) 0%, rgba(244, 192, 37, 0.1) 100%);
            border-color: rgba(244, 192, 37, 0.7);
            box-shadow: 0 0 40px rgba(244, 192, 37, 0.4);
            transform: translateY(-2px);
        }
        
        .hologram-ring {
            position: absolute;
            border: 1px solid rgba(244, 192, 37, 0.25);
            border-radius: 50%;
            animation: rotate 25s linear infinite;
        }
        
        .hologram-ring::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 50%;
            width: 3px;
            height: 3px;
            background: #f4c025;
            border-radius: 50%;
            box-shadow: 0 0 12px #f4c025;
        }
        
        .corner-accent {
            position: absolute;
            width: 28px;
            height: 28px;
            border: 2px solid rgba(244, 192, 37, 0.5);
        }
        
        .corner-tl { top: -2px; left: -2px; border-right: none; border-bottom: none; border-radius: 10px 0 0 0; }
        .corner-tr { top: -2px; right: -2px; border-left: none; border-bottom: none; border-radius: 0 10px 0 0; }
        .corner-bl { bottom: -2px; left: -2px; border-right: none; border-top: none; border-radius: 0 0 0 10px; }
        .corner-br { bottom: -2px; right: -2px; border-left: none; border-top: none; border-radius: 0 0 10px 0; }
        
        .corner-accent::before {
            content: '';
            position: absolute;
            width: 6px;
            height: 6px;
            background: #f4c025;
            border-radius: 50%;
            box-shadow: 0 0 12px #f4c025;
        }
        
        .corner-tl::before { top: 3px; left: 3px; }
        .corner-tr::before { top: 3px; right: 3px; }
        .corner-bl::before { bottom: 3px; left: 3px; }
        .corner-br::before { bottom: 3px; right: 3px; }
        
        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(244, 192, 37, 0.7);
            border-radius: 50%;
            animation: float 8s infinite;
            box-shadow: 0 0 8px rgba(244, 192, 37, 0.8);
        }
        
        .masonic-logo-glow {
            filter: drop-shadow(0 0 25px rgba(244, 192, 37, 0.8)) drop-shadow(0 0 50px rgba(244, 192, 37, 0.4));
        }
        .masonic-logo-circle {
            clip-path: circle(50% at 50% 50%);
        }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex flex-col relative overflow-hidden">
    <!-- Temple Watermark -->
    <div class="temple-watermark" style="background-image: url('../logo/logom.png');"></div>
    
    <!-- Masonic Watermark Background -->
    <div class="masonic-watermark">
        <img src="../logo/logom.png" alt="" class="w-full h-full object-contain opacity-50" />
    </div>
    
    <!-- Snow Container -->
    <div id="snowContainer" class="fixed inset-0 z-1 pointer-events-none"></div>
    
    <!-- Animated Background -->
    <div class="fixed inset-0 z-0">
        <!-- Sacred geometry rings -->
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[800px] h-[800px] border border-primary/8 rounded-full animate-rotate-slow"></div>
        </div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[600px] h-[600px] border border-primary/10 rounded-full animate-rotate-reverse"></div>
        </div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[400px] h-[400px] border border-primary/12 rounded-full animate-rotate-slow"></div>
        </div>
        
        <!-- Floating particles -->
        <div class="particle" style="top: 10%; left: 15%; animation-delay: 0s;"></div>
        <div class="particle" style="top: 20%; left: 85%; animation-delay: 1.5s;"></div>
        <div class="particle" style="top: 65%; left: 12%; animation-delay: 3s;"></div>
        <div class="particle" style="top: 75%; left: 78%; animation-delay: 4.5s;"></div>
        <div class="particle" style="top: 45%; left: 92%; animation-delay: 6s;"></div>
        <div class="particle" style="top: 88%; left: 35%; animation-delay: 7.5s;"></div>
        <div class="particle" style="top: 32%; left: 55%; animation-delay: 2s;"></div>
        <div class="particle" style="top: 58%; left: 25%; animation-delay: 5s;"></div>
    </div>

    <!-- Header -->
    <header class="relative z-50 flex items-center justify-center px-6 py-8 border-b border-primary/12">
        <div class="flex items-center gap-5">
            <div class="size-16 relative group">
                <div class="absolute inset-0 bg-primary/15 rounded-full blur-2xl animate-pulse-slow"></div>
                <div class="absolute inset-0 border border-primary/25 rounded-full animate-rotate-slow"></div>
                <img alt="Logo Masónico" class="w-full h-full object-cover masonic-logo-circle masonic-logo-glow animate-flicker"
                     src="../logo/logom.png" />
            </div>
            <div class="text-center">
                <h1 class="text-slate-100 text-xl md:text-2xl font-bold font-cyber tracking-[0.15em] uppercase sacred-glow">R:. L:. S:. CABALLEROS DE LOS ANDES</h1>
                <p class="text-primary/60 text-[10px] tracking-[0.4em] uppercase">Nro. 181 · Acceso Sagrado</p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center p-4 relative z-10">
        <!-- Login Container -->
        <div class="w-full max-w-[480px] cyber-glass rounded-3xl p-[1px] relative z-10 animate-float">
            <div class="bg-[#000000] rounded-3xl p-8 md:p-10 relative overflow-hidden">
                <!-- Corner accents -->
                <div class="corner-accent corner-tl"></div>
                <div class="corner-accent corner-tr"></div>
                <div class="corner-accent corner-bl"></div>
                <div class="corner-accent corner-br"></div>

                <!-- Holographic rings around logo -->
                <div class="flex justify-center mb-8 relative">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="hologram-ring w-36 h-36"></div>
                        <div class="hologram-ring w-40 h-40" style="animation-direction: reverse; animation-duration: 30s;"></div>
                        <div class="hologram-ring w-44 h-44" style="animation-duration: 35s;"></div>
                    </div>
                    
                    <!-- Masonic Logo -->
                    <div class="relative w-24 h-24 flex items-center justify-center z-10">
                        <div class="absolute inset-0 bg-gradient-to-b from-primary/25 via-primary/10 to-transparent rounded-full blur-xl"></div>
                        <img src="../logo/logom.png"
                             alt="Símbolo Masónico"
                             class="w-full h-full object-cover masonic-logo-circle masonic-logo-glow" />
                    </div>
                </div>

                <!-- Title -->
                <div class="text-center mb-8">
                    <h2 class="text-primary text-xl font-bold font-cyber tracking-[0.25em] uppercase sacred-glow mb-3">
                        Acceso de Hermanos
                    </h2>
                    <div class="w-28 h-px bg-gradient-to-r from-transparent via-primary to-transparent mx-auto"></div>
                </div>

                <!-- Error/Success Messages -->
                <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 flex items-center gap-3">
                    <span class="material-symbols-outlined text-red-400">error</span>
                    <p class="text-red-300 text-sm"><?php echo sanitize($error); ?></p>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/30 flex items-center gap-3">
                    <span class="material-symbols-outlined text-green-400">check_circle</span>
                    <p class="text-green-300 text-sm"><?php echo sanitize($success); ?></p>
                </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" class="space-y-6">
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">
                            <span class="material-symbols-outlined text-sm">mail</span>
                            Correo Electrónico
                        </label>
                        <div class="relative">
                            <input 
                                type="email" 
                                name="email"
                                id="email"
                                class="input-cyber w-full rounded-xl py-4 px-5 text-slate-100 placeholder-slate-600 font-medium"
                                placeholder="hermano@logia181.com"
                                value="<?php echo isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : ''; ?>"
                                required
                                autocomplete="email"
                            />
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary/30">account_circle</span>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">
                            <span class="material-symbols-outlined text-sm">lock</span>
                            Contraseña
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                name="password"
                                id="password"
                                class="input-cyber w-full rounded-xl py-4 px-5 text-slate-100 placeholder-slate-600 font-medium"
                                placeholder="••••••••••••"
                                required
                                autocomplete="current-password"
                            />
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-primary/30 hover:text-primary transition-colors">
                                <span class="material-symbols-outlined" id="eyeIcon">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between text-[10px]">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-primary/30 bg-primary/5 text-primary focus:ring-primary/50 accent-primary" <?php echo isset($_COOKIE['remember_email']) ? 'checked' : ''; ?> />
                            <span class="text-slate-400 group-hover:text-primary/80 transition-colors">Recordar acceso</span>
                        </label>
                        <a href="forgot-password.php" class="text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">lock_reset</span>
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="btn-cyber w-full py-4 rounded-xl text-primary font-bold font-cyber tracking-[0.2em] text-[11px] flex items-center justify-center gap-3 group"
                    >
                        <span class="material-symbols-outlined group-hover:rotate-12 transition-transform">lock_open</span>
                        <span>Iniciar Sesión</span>
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                </form>

                <!-- Security Info -->
                <div class="mt-8 pt-6 border-t border-primary/10">
                    <div class="flex items-center justify-center gap-6 text-[9px] text-slate-500 uppercase tracking-[0.15em] font-cyber">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-primary text-xs">shield</span>
                            <span>Encriptado</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-primary text-xs">security</span>
                            <span>Seguro</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 py-6 px-6 border-t border-primary/10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Botón Volver a Página Principal -->
            <a href="/index.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-all mb-6">
                <span class="material-symbols-outlined text-primary text-sm">arrow_back</span>
                <span class="text-primary text-xs font-bold uppercase tracking-wider">Volver a la Página Principal</span>
            </a>
            
            <p class="text-primary/40 text-[9px] uppercase tracking-[0.35em] font-cyber">
                A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.
            </p>
            <p class="text-primary/30 text-[8px] uppercase tracking-[0.2em] font-cyber mt-2">
                © 6024 R:. L:. S:. Caballeros de los Andes Nro. 181
            </p>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility_off';
            }
        }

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
        
        setInterval(createSnowflake, 150);

        // Add subtle mouse parallax effect
        document.addEventListener('mousemove', (e) => {
            const rings = document.querySelectorAll('.hologram-ring');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            rings.forEach((ring, index) => {
                const speed = (index + 1) * 6;
                ring.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
            });
        });
    </script>
</body>
</html>
