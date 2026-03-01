<?php
require_once '../config/config.php';
requireAuth();

$user = getCurrentUser();

// Verificar que solo Maestros puedan acceder al dashboard
if ($user['grado_masónico'] !== 'Maestro') {
    // Redirigir a perfil de iniciado si no es Maestro
    header('Location: perfil.php');
    exit;
}

$db = Database::getInstance()->getConnection();

// Obtener estadísticas
$stats = [
    'miembros_activos' => $db->query("SELECT COUNT(*) FROM miembros WHERE estado = 'Activo'")->fetchColumn(),
    'aprendices' => $db->query("SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Aprendiz' AND estado = 'Activo'")->fetchColumn(),
    'companeros' => $db->query("SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Compañero' AND estado = 'Activo'")->fetchColumn(),
    'maestros' => $db->query("SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Maestro' AND estado = 'Activo'")->fetchColumn(),
];

// Obtener miembros recientes
$recentMembers = $db->query("SELECT id, nombre_completo, nombre_masónico, grado_masónico, estado, fecha_iniciacion FROM miembros ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="flex-1 p-4 md:p-6 lg:p-8 overflow-y-auto">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl md:text-2xl lg:text-3xl font-bold font-cyber text-primary sacred-glow">Dashboard Administrativo</h1>
            <p class="text-slate-400 text-xs md:text-sm mt-1">Bienvenido, Venerable Hermano <?php echo sanitize($user['nombre_masónico']); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-slate-500 text-xs font-tech"><?php echo date('d/m/Y H:i'); ?></span>
        </div>
    </div>

    <!-- Stats Grid - Responsivo -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
        <!-- Total Miembros -->
        <div class="cyber-card p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="size-10 md:size-12 rounded-xl bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-2xl md:text-3xl">people</span>
                </div>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] md:text-xs uppercase tracking-wider font-cyber">Miembros Activos</p>
                <p class="text-2xl md:text-3xl font-bold text-primary mt-1 sacred-glow"><?php echo $stats['miembros_activos']; ?></p>
            </div>
        </div>

        <!-- Aprendices -->
        <div class="cyber-card p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="size-10 md:size-12 rounded-xl bg-blue-500/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-400 text-2xl md:text-3xl">star</span>
                </div>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] md:text-xs uppercase tracking-wider font-cyber">Aprendices</p>
                <p class="text-2xl md:text-3xl font-bold text-blue-400 mt-1"><?php echo $stats['aprendices']; ?></p>
            </div>
        </div>

        <!-- Compañeros -->
        <div class="cyber-card p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="size-10 md:size-12 rounded-xl bg-yellow-500/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-400 text-2xl md:text-3xl">star_half</span>
                </div>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] md:text-xs uppercase tracking-wider font-cyber">Compañeros</p>
                <p class="text-2xl md:text-3xl font-bold text-yellow-400 mt-1"><?php echo $stats['companeros']; ?></p>
            </div>
        </div>

        <!-- Maestros -->
        <div class="cyber-card p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="size-10 md:size-12 rounded-xl bg-purple-500/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-400 text-2xl md:text-3xl">star_rate</span>
                </div>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] md:text-xs uppercase tracking-wider font-cyber">Maestros</p>
                <p class="text-2xl md:text-3xl font-bold text-purple-400 mt-1"><?php echo $stats['maestros']; ?></p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid - Responsivo -->
    <div class="grid grid-cols-1 gap-6 mb-6 md:mb-8">
        <!-- Recent Members Table -->
        <div class="cyber-card overflow-hidden">
            <div class="flex items-center justify-between mb-4 md:mb-6 px-4 md:px-6 pt-4 md:pt-6">
                <h2 class="text-base md:text-lg font-bold font-cyber text-primary uppercase tracking-wider">Miembros Recientes</h2>
                <a href="members.php" class="text-primary/70 hover:text-primary text-xs md:text-sm flex items-center gap-1 transition-colors">
                    <span>Ver todos</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-primary/10">
                            <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Hermano</th>
                            <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Grado</th>
                            <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentMembers as $member): ?>
                        <tr class="border-b border-primary/5 hover:bg-primary/5 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2 md:gap-3">
                                    <div class="size-8 md:size-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-primary text-xs md:text-sm">person</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-slate-200 font-medium text-xs md:text-sm truncate"><?php echo sanitize($member['nombre_masónico']); ?></p>
                                        <p class="text-slate-500 text-[10px] md:text-xs truncate"><?php echo sanitize($member['nombre_completo']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-[10px] md:text-xs uppercase tracking-wider <?php echo getGradoColor($member['grado_masónico']); ?> font-cyber"><?php echo sanitize($member['grado_masónico']); ?></span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[9px] md:text-[10px] uppercase tracking-wider font-cyber <?php echo $member['estado'] === 'Activo' ? 'bg-green-500/10 text-green-400' : 'bg-slate-500/10 text-slate-400'; ?>">
                                    <?php echo sanitize($member['estado']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions - Responsivo -->
        <div class="cyber-card">
            <h2 class="text-base md:text-lg font-bold font-cyber text-primary uppercase tracking-wider mb-4 md:mb-6 px-4 md:px-6 pt-4 md:pt-6">Gestión Administrativa</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-4 md:p-6 pt-0">
                <a href="members.php?action=create" class="flex items-center gap-3 p-4 rounded-xl bg-primary/5 border border-primary/10 hover:border-primary/30 hover:bg-primary/10 transition-all group">
                    <div class="size-10 rounded-lg bg-primary/20 flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined text-primary text-xl">person_add</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-200 font-medium text-sm">Nuevo Miembro</p>
                        <p class="text-slate-500 text-xs">Registrar hermano</p>
                    </div>
                    <span class="material-symbols-outlined text-primary/50 group-hover:text-primary transition-colors flex-shrink-0">arrow_forward</span>
                </a>

                <a href="members.php" class="flex items-center gap-3 p-4 rounded-xl bg-primary/5 border border-primary/10 hover:border-primary/30 hover:bg-primary/10 transition-all group">
                    <div class="size-10 rounded-lg bg-primary/20 flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined text-primary text-xl">people</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-200 font-medium text-sm">Gestionar Miembros</p>
                        <p class="text-slate-500 text-xs">CRUD completo</p>
                    </div>
                    <span class="material-symbols-outlined text-primary/50 group-hover:text-primary transition-colors flex-shrink-0">arrow_forward</span>
                </a>

                <a href="activity-log.php" class="flex items-center gap-3 p-4 rounded-xl bg-primary/5 border border-primary/10 hover:border-primary/30 hover:bg-primary/10 transition-all group">
                    <div class="size-10 rounded-lg bg-primary/20 flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined text-primary text-xl">history</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-200 font-medium text-sm">Actividad</p>
                        <p class="text-slate-500 text-xs">Ver logs</p>
                    </div>
                    <span class="material-symbols-outlined text-primary/50 group-hover:text-primary transition-colors flex-shrink-0">arrow_forward</span>
                </a>

                <a href="../" class="flex items-center gap-3 p-4 rounded-xl bg-primary/5 border border-primary/10 hover:border-primary/30 hover:bg-primary/10 transition-all group">
                    <div class="size-10 rounded-lg bg-primary/20 flex items-center justify-center group-hover:scale-110 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined text-primary text-xl">public</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-200 font-medium text-sm">Página Pública</p>
                        <p class="text-slate-500 text-xs">Ver portal</p>
                    </div>
                    <span class="material-symbols-outlined text-primary/50 group-hover:text-primary transition-colors flex-shrink-0">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover { transition: all 0.4s ease; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 40px rgba(244, 192, 37, 0.2); border-color: rgba(244, 192, 37, 0.4); }
</style>

<?php include 'includes/footer.php'; ?>
