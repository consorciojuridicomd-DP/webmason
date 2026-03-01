<?php
require_once '../config/config.php';
requireAuth();

$user = getCurrentUser();
$db = Database::getInstance()->getConnection();
$pageTitle = 'Actividad del Sistema';

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Get logs
$countStmt = $db->query("SELECT COUNT(*) FROM actividad_logs");
$totalLogs = $countStmt->fetchColumn();
$totalPages = ceil($totalLogs / $perPage);

$stmt = $db->prepare("SELECT al.*, m.nombre_masónico FROM actividad_logs al LEFT JOIN miembros m ON al.miembro_id = m.id ORDER BY al.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute();
$logs = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="flex-1 p-6 md:p-8 overflow-y-auto">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold font-cyber text-primary sacred-glow">Actividad del Sistema</h1>
            <p class="text-slate-400 text-sm mt-1">Registro de acciones y eventos</p>
        </div>
    </div>

    <!-- Activity Logs Table -->
    <div class="cyber-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-primary/10">
                        <th class="text-left py-4 px-4 text-xs uppercase tracking-wider text-slate-400 font-cyber">Fecha/Hora</th>
                        <th class="text-left py-4 px-4 text-xs uppercase tracking-wider text-slate-400 font-cyber">Hermano</th>
                        <th class="text-left py-4 px-4 text-xs uppercase tracking-wider text-slate-400 font-cyber">Acción</th>
                        <th class="text-left py-4 px-4 text-xs uppercase tracking-wider text-slate-400 font-cyber">Descripción</th>
                        <th class="text-left py-4 px-4 text-xs uppercase tracking-wider text-slate-400 font-cyber">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-500">
                            <span class="material-symbols-outlined text-5xl mb-4 opacity-50">history</span>
                            <p>No hay registros de actividad</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                    <tr class="border-b border-primary/5 hover:bg-primary/5 transition-colors">
                        <td class="py-4 px-4 text-sm text-slate-400">
                            <?php echo date('d/m/Y H:i', strtotime($log['created_at'])); ?>
                        </td>
                        <td class="py-4 px-4">
                            <?php if ($log['nombre_masónico']): ?>
                            <span class="text-primary text-sm font-medium"><?php echo sanitize($log['nombre_masónico']); ?></span>
                            <?php else: ?>
                            <span class="text-slate-500 text-sm">Sistema</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-primary/10 border border-primary/20 text-[10px] uppercase tracking-wider text-primary font-cyber">
                                <span class="material-symbols-outlined text-xs">
                                    <?php
                                    $iconMap = [
                                        'LOGIN' => 'login',
                                        'LOGOUT' => 'logout',
                                        'MEMBER_CREATE' => 'person_add',
                                        'MEMBER_UPDATE' => 'edit',
                                        'MEMBER_DELETE' => 'delete',
                                        'PASSWORD_RESET_REQUEST' => 'lock_reset',
                                        'PASSWORD_RESET_SUCCESS' => 'password',
                                    ];
                                    echo $iconMap[$log['accion']] ?? 'info';
                                    ?>
                                </span>
                                <?php echo sanitize(str_replace('_', ' ', $log['accion'])); ?>
                            </span>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-400 max-w-md truncate">
                            <?php echo sanitize($log['descripcion'] ?? '-'); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-500 font-mono">
                            <?php echo sanitize($log['ip_address'] ?? '-'); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex items-center justify-between px-6 py-4 border-t border-primary/10">
            <p class="text-slate-500 text-xs">Mostrando <?php echo $offset + 1; ?> - <?php echo min($offset + $perPage, $totalLogs); ?> de <?php echo $totalLogs; ?> registros</p>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </a>
                <?php endif; ?>
                
                <span class="px-4 py-1.5 rounded-lg bg-primary/20 border border-primary/30 text-sm font-medium"><?php echo $page; ?> / <?php echo $totalPages; ?></span>
                
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
