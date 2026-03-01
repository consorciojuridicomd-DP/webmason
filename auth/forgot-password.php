<?php
require_once '../config/config.php';
session_start();

if (isLoggedIn()) {
    redirect(APP_URL . '/dashboard/index.php');
}

$error = '';
$success = '';
$emailSent = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    
    if (empty($email)) {
        $error = 'Por favor ingrese su correo electrónico';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido';
    } else {
        $db = Database::getInstance()->getConnection();
        
        // Verificar si el email existe
        $stmt = $db->prepare("SELECT id, nombre_completo, nombre_masónico, email FROM miembros WHERE email = ? AND estado = 'Activo'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generar token único
            $token = generateToken(64);
            $expiresAt = date('Y-m-d H:i:s', time() + TOKEN_EXPIRY);
            
            // Guardar token en la base de datos
            $stmt = $db->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expiresAt]);
            
            // En producción, aquí enviarías el email
            // Por ahora, mostramos el token para demostración
            $resetLink = APP_URL . '/auth/reset-password.php?token=' . $token;
            $success = "Se ha enviado un enlace de recuperación a su correo electrónico.";
            $emailSent = $email;
            $demoToken = $resetLink;
            
            logActivity('PASSWORD_RESET_REQUEST', "Solicitud de recuperación para email: $email");
        } else {
            // Por seguridad, no revelamos si el email existe o no
            $success = "Si el correo electrónico está registrado, recibirá un enlace de recuperación.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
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
                        "neon-blue": "#00d9ff",
                    },
                    fontFamily: {
                        cyber: ["Orbitron", "sans-serif"],
                        tech: ["Rajdhani", "sans-serif"]
                    },
                    animation: {
                        "pulse-slow": "pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite",
                        "float": "float 6s ease-in-out infinite",
                        "rotate-slow": "rotate 40s linear infinite",
                    }
                },
            },
        }
    </script>
    <style>
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        
        body { background-color: #000000; }
        
        .cyber-glass {
            background: linear-gradient(135deg, rgba(5, 5, 5, 0.98) 0%, rgba(0, 0, 0, 0.99) 100%);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(244, 192, 37, 0.25);
            box-shadow: 0 0 80px rgba(244, 192, 37, 0.1);
        }
        
        .sacred-glow {
            text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4);
        }
        
        .masonic-watermark {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 500px; height: 500px;
            opacity: 0.06;
            pointer-events: none;
            z-index: 0;
        }
        
        .input-cyber {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.03) 0%, rgba(0, 217, 255, 0.02) 100%);
            border: 1px solid rgba(244, 192, 37, 0.25);
            transition: all 0.4s ease;
        }
        
        .input-cyber:focus {
            border-color: #f4c025;
            box-shadow: 0 0 25px rgba(244, 192, 37, 0.35);
            outline: none;
        }
        
        .btn-cyber {
            background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%);
            border: 1px solid rgba(244, 192, 37, 0.4);
            transition: all 0.4s ease;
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
        
        .masonic-logo-glow {
            filter: drop-shadow(0 0 25px rgba(244, 192, 37, 0.8));
        }
        
        .particle {
            position: absolute;
            width: 2px; height: 2px;
            background: rgba(244, 192, 37, 0.7);
            border-radius: 50%;
            animation: float 8s infinite;
        }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex flex-col relative overflow-hidden">
    <!-- Masonic Watermark -->
    <div class="masonic-watermark">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg" alt="" class="w-full h-full object-contain" />
    </div>
    
    <!-- Background -->
    <div class="fixed inset-0 z-0">
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[700px] h-[700px] border border-primary/8 rounded-full animate-rotate-slow"></div>
        </div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-[500px] h-[500px] border border-primary/10 rounded-full animate-rotate-slow" style="animation-direction: reverse;"></div>
        </div>
        <div class="particle" style="top: 15%; left: 20%;"></div>
        <div class="particle" style="top: 70%; left: 80%; animation-delay: 2s;"></div>
        <div class="particle" style="top: 40%; left: 90%; animation-delay: 4s;"></div>
        <div class="particle" style="top: 85%; left: 30%; animation-delay: 6s;"></div>
    </div>

    <!-- Header -->
    <header class="relative z-50 flex items-center justify-center px-6 py-8 border-b border-primary/12">
        <div class="flex items-center gap-4">
            <div class="size-14 relative">
                <div class="absolute inset-0 bg-primary/15 rounded-full blur-xl animate-pulse-slow"></div>
                <img alt="Logo" class="w-full h-full object-contain relative z-10 masonic-logo-glow" src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg" />
            </div>
            <div class="text-center">
                <h1 class="text-slate-100 text-lg font-bold font-cyber tracking-[0.15em] uppercase sacred-glow">Recuperar Contraseña</h1>
                <p class="text-primary/60 text-[9px] tracking-[0.3em] uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 flex items-center justify-center p-4 relative z-10">
        <div class="w-full max-w-[460px] cyber-glass rounded-3xl p-[1px] animate-float">
            <div class="bg-[#000000] rounded-3xl p-8 md:p-10 relative">
                <!-- Holographic rings -->
                <div class="flex justify-center mb-8 relative">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="hologram-ring w-32 h-32"></div>
                        <div class="hologram-ring w-36 h-36" style="animation-direction: reverse;"></div>
                    </div>
                    <div class="relative w-20 h-20 flex items-center justify-center z-10">
                        <div class="absolute inset-0 bg-primary/20 rounded-full blur-xl"></div>
                        <span class="material-symbols-outlined text-primary text-5xl">lock_reset</span>
                    </div>
                </div>

                <!-- Title -->
                <div class="text-center mb-8">
                    <h2 class="text-primary text-lg font-bold font-cyber tracking-[0.2em] uppercase sacred-glow mb-2">Recuperación de Acceso</h2>
                    <div class="w-24 h-px bg-gradient-to-r from-transparent via-primary to-transparent mx-auto"></div>
                    <p class="text-slate-400 text-sm mt-4">Ingrese su correo electrónico registrado y le enviaremos un enlace para restablecer su contraseña.</p>
                </div>

                <!-- Messages -->
                <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 flex items-center gap-3">
                    <span class="material-symbols-outlined text-red-400">error</span>
                    <p class="text-red-300 text-sm"><?php echo sanitize($error); ?></p>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/30 flex items-center gap-3">
                    <span class="material-symbols-outlined text-green-400">check_circle</span>
                    <div>
                        <p class="text-green-300 text-sm mb-2"><?php echo sanitize($success); ?></p>
                        <?php if (isset($demoToken)): ?>
                        <p class="text-green-400/70 text-xs mt-2">DEMO - Enlace generado:</p>
                        <a href="<?php echo $demoToken; ?>" class="text-green-400 text-xs underline break-all"><?php echo $demoToken; ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Form -->
                <?php if (!$emailSent): ?>
                <form method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">
                            <span class="material-symbols-outlined text-sm">mail</span>
                            Correo Electrónico
                        </label>
                        <div class="relative">
                            <input type="email" name="email" id="email" class="input-cyber w-full rounded-xl py-4 px-5 text-slate-100 placeholder-slate-600 font-medium" placeholder="hermano@logia181.com" required autocomplete="email" />
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary/30">email</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-cyber w-full py-4 rounded-xl text-primary font-bold font-cyber tracking-[0.2em] text-[11px] flex items-center justify-center gap-3 group">
                        <span class="material-symbols-outlined">send</span>
                        <span>Enviar Enlace de Recuperación</span>
                    </button>
                </form>
                <?php else: ?>
                <div class="text-center py-6">
                    <p class="text-slate-400 text-sm mb-6">Revise su bandeja de entrada o carpeta de spam.</p>
                    <a href="login.php" class="text-primary/80 hover:text-primary transition-colors text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Volver al Login
                    </a>
                </div>
                <?php endif; ?>

                <!-- Back to Login -->
                <?php if (!$emailSent): ?>
                <div class="mt-8 pt-6 border-t border-primary/10 text-center">
                    <a href="login.php" class="text-slate-400 hover:text-primary transition-colors text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Volver al Login
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 py-6 px-6 border-t border-primary/10">
        <div class="max-w-4xl mx-auto text-center">
            <p class="text-primary/40 text-[9px] uppercase tracking-[0.35em] font-cyber">A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.</p>
            <p class="text-primary/30 text-[8px] uppercase tracking-[0.2em] font-cyber mt-2">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
        </div>
    </footer>
</body>
</html>
