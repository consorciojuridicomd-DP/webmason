<?php
require_once '../config/config.php';
session_start();

if (isLoggedIn()) {
    redirect(APP_URL . '/dashboard/index.php');
}

$error = '';
$success = '';
$token = $_GET['token'] ?? '';
$tokenValid = false;
$user = null;

// Verificar token
if (!empty($token)) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT pr.email, m.nombre_completo, m.nombre_masónico FROM password_resets pr JOIN miembros m ON pr.email = m.email WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = 0");
    $stmt->execute([$token]);
    $resetData = $stmt->fetch();
    
    if ($resetData) {
        $tokenValid = true;
        $user = $resetData;
    } else {
        $error = 'El enlace de recuperación es inválido o ha expirado. Por favor solicite uno nuevo.';
    }
} else {
    $error = 'Token de recuperación no proporcionado.';
}

// Procesar nueva contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValid) {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirmPassword)) {
        $error = 'Por favor ingrese y confirme su nueva contraseña';
    } elseif ($password !== $confirmPassword) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } else {
        $db = Database::getInstance()->getConnection();
        
        // Actualizar contraseña
        $hashedPassword = hashPassword($password);
        $stmt = $db->prepare("UPDATE miembros SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $user['email']]);
        
        // Marcar token como usado
        $stmt = $db->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
        $stmt->execute([$token]);
        
        logActivity('PASSWORD_RESET_SUCCESS', "Contraseña restablecida para email: {$user['email']}");
        
        $success = 'Su contraseña ha sido actualizada exitosamente. Ahora puede iniciar sesión.';
        $tokenValid = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - R:. L:. S:. Caballeros de los Andes Nro. 181</title>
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
        .cyber-glass { background: linear-gradient(135deg, rgba(5, 5, 5, 0.98) 0%, rgba(0, 0, 0, 0.99) 100%); backdrop-filter: blur(30px); border: 1px solid rgba(244, 192, 37, 0.25); box-shadow: 0 0 80px rgba(244, 192, 37, 0.1); }
        .sacred-glow { text-shadow: 0 0 10px rgba(244, 192, 37, 0.9), 0 0 20px rgba(244, 192, 37, 0.6), 0 0 40px rgba(244, 192, 37, 0.4); }
        .masonic-watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 500px; height: 500px; opacity: 0.06; pointer-events: none; z-index: 0; }
        .input-cyber { background: linear-gradient(135deg, rgba(244, 192, 37, 0.03) 0%, rgba(0, 217, 255, 0.02) 100%); border: 1px solid rgba(244, 192, 37, 0.25); transition: all 0.4s ease; }
        .input-cyber:focus { border-color: #f4c025; box-shadow: 0 0 25px rgba(244, 192, 37, 0.35); outline: none; }
        .btn-cyber { background: linear-gradient(135deg, rgba(244, 192, 37, 0.2) 0%, rgba(244, 192, 37, 0.05) 100%); border: 1px solid rgba(244, 192, 37, 0.4); transition: all 0.4s ease; }
        .btn-cyber:hover { background: linear-gradient(135deg, rgba(244, 192, 37, 0.35) 0%, rgba(244, 192, 37, 0.1) 100%); border-color: rgba(244, 192, 37, 0.7); box-shadow: 0 0 40px rgba(244, 192, 37, 0.4); transform: translateY(-2px); }
        .hologram-ring { position: absolute; border: 1px solid rgba(244, 192, 37, 0.25); border-radius: 50%; animation: rotate 25s linear infinite; }
        .masonic-logo-glow { filter: drop-shadow(0 0 25px rgba(244, 192, 37, 0.8)); }
        .particle { position: absolute; width: 2px; height: 2px; background: rgba(244, 192, 37, 0.7); border-radius: 50%; animation: float 8s infinite; }
    </style>
</head>
<body class="font-tech text-slate-100 min-h-screen flex flex-col relative overflow-hidden">
    <div class="masonic-watermark">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg" alt="" class="w-full h-full object-contain" />
    </div>
    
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
    </div>

    <header class="relative z-50 flex items-center justify-center px-6 py-8 border-b border-primary/12">
        <div class="flex items-center gap-4">
            <div class="size-14 relative">
                <div class="absolute inset-0 bg-primary/15 rounded-full blur-xl animate-pulse-slow"></div>
                <img alt="Logo" class="w-full h-full object-contain relative z-10 masonic-logo-glow" src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg" />
            </div>
            <div class="text-center">
                <h1 class="text-slate-100 text-lg font-bold font-cyber tracking-[0.15em] uppercase sacred-glow">Nueva Contraseña</h1>
                <p class="text-primary/60 text-[9px] tracking-[0.3em] uppercase">R:. L:. S:. Caballeros de los Andes Nro. 181</p>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 relative z-10">
        <div class="w-full max-w-[460px] cyber-glass rounded-3xl p-[1px] animate-float">
            <div class="bg-[#000000] rounded-3xl p-8 md:p-10 relative">
                <div class="flex justify-center mb-8 relative">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="hologram-ring w-32 h-32"></div>
                        <div class="hologram-ring w-36 h-36" style="animation-direction: reverse;"></div>
                    </div>
                    <div class="relative w-20 h-20 flex items-center justify-center z-10">
                        <div class="absolute inset-0 bg-primary/20 rounded-full blur-xl"></div>
                        <span class="material-symbols-outlined text-primary text-5xl">password</span>
                    </div>
                </div>

                <div class="text-center mb-8">
                    <h2 class="text-primary text-lg font-bold font-cyber tracking-[0.2em] uppercase sacred-glow mb-2">Establecer Nueva Contraseña</h2>
                    <div class="w-24 h-px bg-gradient-to-r from-transparent via-primary to-transparent mx-auto"></div>
                    <?php if ($tokenValid && $user): ?>
                    <p class="text-slate-400 text-sm mt-4">Hermano <span class="text-primary"><?php echo sanitize($user['nombre_masónico']); ?></span>, ingrese su nueva contraseña.</p>
                    <?php endif; ?>
                </div>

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
                <a href="login.php" class="btn-cyber w-full py-4 rounded-xl text-primary font-bold font-cyber tracking-[0.2em] text-[11px] flex items-center justify-center gap-3 group">
                    <span class="material-symbols-outlined">login</span>
                    <span>Ir al Login</span>
                </a>
                <?php elseif ($tokenValid): ?>
                <form method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">
                            <span class="material-symbols-outlined text-sm">lock</span>
                            Nueva Contraseña
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" class="input-cyber w-full rounded-xl py-4 px-5 text-slate-100 placeholder-slate-600 font-medium" placeholder="Mínimo 8 caracteres" required minlength="8" />
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary/30">security</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">
                            <span class="material-symbols-outlined text-sm">lock</span>
                            Confirmar Contraseña
                        </label>
                        <div class="relative">
                            <input type="password" name="confirm_password" id="confirm_password" class="input-cyber w-full rounded-xl py-4 px-5 text-slate-100 placeholder-slate-600 font-medium" placeholder="Repita la contraseña" required />
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary/30">check</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-cyber w-full py-4 rounded-xl text-primary font-bold font-cyber tracking-[0.2em] text-[11px] flex items-center justify-center gap-3 group">
                        <span class="material-symbols-outlined">check_circle</span>
                        <span>Actualizar Contraseña</span>
                    </button>
                </form>
                <?php else: ?>
                <div class="text-center py-6">
                    <a href="forgot-password.php" class="text-primary/80 hover:text-primary transition-colors text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm">lock_reset</span>
                        Solicitar Nuevo Enlace
                    </a>
                </div>
                <?php endif; ?>

                <div class="mt-8 pt-6 border-t border-primary/10 text-center">
                    <a href="login.php" class="text-slate-400 hover:text-primary transition-colors text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Volver al Login
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="relative z-10 py-6 px-6 border-t border-primary/10">
        <div class="max-w-4xl mx-auto text-center">
            <p class="text-primary/40 text-[9px] uppercase tracking-[0.35em] font-cyber">A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.</p>
            <p class="text-primary/30 text-[8px] uppercase tracking-[0.2em] font-cyber mt-2">© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181</p>
        </div>
    </footer>
</body>
</html>
