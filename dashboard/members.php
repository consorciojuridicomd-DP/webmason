<?php
require_once '../config/config.php';
requireAuth();

$user = getCurrentUser();

// Verificar que solo Maestros puedan acceder
if ($user['grado_masónico'] !== 'Maestro') {
    header('Location: perfil.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$pageTitle = 'Gestión de Miembros';

// Procesar acciones CRUD
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

// CREATE / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    
    if ($postAction === 'create' || $postAction === 'update') {
        $nombre_completo = sanitize($_POST['nombre_completo'] ?? '');
        $nombre_masonico = sanitize($_POST['nombre_masonico'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $grado_masonico = $_POST['grado_masonico'] ?? 'Aprendiz';
        $estado = $_POST['estado'] ?? 'Activo';
        $fecha_iniciacion = $_POST['fecha_iniciacion'] ?? null;
        $telefono = sanitize($_POST['telefono'] ?? '');
        $ocupacion = sanitize($_POST['ocupacion'] ?? '');
        $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
        
        $errors = [];
        
        if (empty($nombre_completo)) $errors[] = 'El nombre completo es requerido';
        if (empty($nombre_masonico)) $errors[] = 'El nombre masónico es requerido';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido';
        
        if ($postAction === 'create') {
            $password = $_POST['password'] ?? '';
            if (empty($password)) $errors[] = 'La contraseña es requerida';
            if (strlen($password) < 8) $errors[] = 'La contraseña debe tener 8 caracteres';
            
            $stmt = $db->prepare("SELECT id FROM miembros WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) $errors[] = 'El email ya está registrado';
        }
        
        if ($postAction === 'update') {
            $memberId = $_POST['id'] ?? 0;
            $stmt = $db->prepare("SELECT id FROM miembros WHERE email = ? AND id != ?");
            $stmt->execute([$email, $memberId]);
            if ($stmt->fetch()) $errors[] = 'El email ya está registrado';
        }
        
        if (empty($errors)) {
            if ($postAction === 'create') {
                $hashedPassword = hashPassword($password);
                $stmt = $db->prepare("INSERT INTO miembros (nombre_completo, nombre_masónico, email, password, grado_masónico, estado, fecha_iniciacion, telefono, ocupacion, fecha_nacimiento) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre_completo, $nombre_masonico, $email, $hashedPassword, $grado_masonico, $estado, $fecha_iniciacion, $telefono, $ocupacion, $fecha_nacimiento]);
                
                $message = 'Miembro registrado exitosamente';
                $messageType = 'success';
                logActivity('MEMBER_CREATE', "Nuevo miembro: $nombre_masonico");
                $action = 'list';
            } else {
                $memberId = $_POST['id'] ?? 0;
                $stmt = $db->prepare("UPDATE miembros SET nombre_completo = ?, nombre_masónico = ?, email = ?, grado_masónico = ?, estado = ?, fecha_iniciacion = ?, telefono = ?, ocupacion = ?, fecha_nacimiento = ? WHERE id = ?");
                $stmt->execute([$nombre_completo, $nombre_masonico, $email, $grado_masonico, $estado, $fecha_iniciacion, $telefono, $ocupacion, $fecha_nacimiento, $memberId]);
                
                $message = 'Miembro actualizado exitosamente';
                $messageType = 'success';
                logActivity('MEMBER_UPDATE', "Miembro actualizado: $nombre_masonico (ID: $memberId)");
                $action = 'list';
            }
        } else {
            $message = implode('<br>', $errors);
            $messageType = 'error';
        }
    }
    
    // DELETE
    if ($postAction === 'delete') {
        $memberId = $_POST['id'] ?? 0;
        $stmt = $db->prepare("SELECT nombre_masónico FROM miembros WHERE id = ?");
        $stmt->execute([$memberId]);
        $member = $stmt->fetch();
        
        if ($member) {
            $stmt = $db->prepare("UPDATE miembros SET estado = 'Inactivo' WHERE id = ?");
            $stmt->execute([$memberId]);
            
            $message = 'Miembro eliminado exitosamente';
            $messageType = 'success';
            logActivity('MEMBER_DELETE', "Miembro eliminado: {$member['nombre_masónico']} (ID: $memberId)");
        }
    }
}

// Obtener miembro para editar
$editMember = null;
if ($action === 'edit') {
    $memberId = $_GET['id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM miembros WHERE id = ?");
    $stmt->execute([$memberId]);
    $editMember = $stmt->fetch();
    if (!$editMember) {
        $action = 'list';
    }
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Search
$search = sanitize($_GET['search'] ?? '');
$searchQuery = '';
$searchParams = [];

if (!empty($search)) {
    $searchQuery = "WHERE nombre_completo LIKE ? OR nombre_masónico LIKE ? OR email LIKE ?";
    $searchParam = "%$search%";
    $searchParams = [$searchParam, $searchParam, $searchParam];
}

// Get members
$countStmt = $db->prepare("SELECT COUNT(*) FROM miembros $searchQuery");
$countStmt->execute($searchParams);
$totalMembers = $countStmt->fetchColumn();
$totalPages = ceil($totalMembers / $perPage);

$stmt = $db->prepare("SELECT * FROM miembros $searchQuery ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($searchParams);
$members = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="flex-1 p-4 md:p-6 lg:p-8 overflow-y-auto">
    <!-- Flash Message -->
    <?php if ($message): ?>
    <div class="mb-6 p-4 rounded-xl <?php echo $messageType === 'success' ? 'bg-green-500/10 border border-green-500/30' : 'bg-red-500/10 border border-red-500/30'; ?> flex items-center gap-3">
        <span class="material-symbols-outlined <?php echo $messageType === 'success' ? 'text-green-400' : 'text-red-400'; ?>">
            <?php echo $messageType === 'success' ? 'check_circle' : 'error'; ?>
        </span>
        <p class="<?php echo $messageType === 'success' ? 'text-green-300' : 'text-red-300'; ?> text-sm"><?php echo $message; ?></p>
    </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl md:text-2xl font-bold font-cyber text-primary sacred-glow">
                <?php echo $action === 'create' ? 'Nuevo Miembro' : ($action === 'edit' ? 'Editar Miembro' : 'Gestión de Miembros'); ?>
            </h1>
            <p class="text-slate-400 text-xs md:text-sm mt-1">Administre los hermanos de la Logia</p>
        </div>
        <?php if ($action === 'list'): ?>
        <div class="flex items-center gap-3">
            <form method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Buscar..." class="input-cyber rounded-xl py-2 pl-10 pr-4 bg-primary/5 border border-primary/20 text-sm w-40 focus:w-56 transition-all" />
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary/40 text-sm">search</span>
                </div>
                <button type="submit" class="p-2 rounded-xl bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-sm">filter_list</span>
                </button>
            </form>
            <a href="?action=create" class="btn-cyber px-4 py-2 rounded-xl text-primary font-bold font-cyber tracking-wider text-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">person_add</span>
                <span>Nuevo</span>
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($action === 'list'): ?>
    <!-- Members Table -->
    <div class="cyber-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-primary/10">
                        <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Miembro</th>
                        <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Email</th>
                        <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Grado</th>
                        <th class="text-left py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Estado</th>
                        <th class="text-right py-3 px-4 text-[10px] md:text-xs uppercase tracking-wider text-slate-400 font-cyber">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-500">
                            <span class="material-symbols-outlined text-5xl mb-4 opacity-50">inbox</span>
                            <p>No se encontraron miembros</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($members as $member): ?>
                    <tr class="border-b border-primary/5 hover:bg-primary/5 transition-colors">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="size-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary text-sm">person</span>
                                </div>
                                <div>
                                    <p class="text-slate-200 font-medium text-sm"><?php echo sanitize($member['nombre_masónico']); ?></p>
                                    <p class="text-slate-500 text-xs"><?php echo sanitize($member['nombre_completo']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-sm text-slate-400"><?php echo sanitize($member['email']); ?></td>
                        <td class="py-3 px-4">
                            <span class="text-[10px] md:text-xs uppercase tracking-wider <?php echo getGradoColor($member['grado_masónico']); ?> font-cyber"><?php echo sanitize($member['grado_masónico']); ?></span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[10px] uppercase tracking-wider font-cyber <?php echo $member['estado'] === 'Activo' ? 'bg-green-500/10 text-green-400' : 'bg-slate-500/10 text-slate-400'; ?>">
                                <?php echo sanitize($member['estado']); ?>
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="?action=edit&id=<?php echo $member['id']; ?>" class="p-2 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors" title="Editar">
                                    <span class="material-symbols-outlined text-primary text-sm">edit</span>
                                </a>
                                <form method="POST" onsubmit="return confirm('¿Está seguro de eliminar este miembro?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                    <button type="submit" class="p-2 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition-colors" title="Eliminar">
                                        <span class="material-symbols-outlined text-red-400 text-sm">delete</span>
                                    </button>
                                </form>
                            </div>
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
            <p class="text-slate-500 text-xs">Mostrando <?php echo $offset + 1; ?> - <?php echo min($offset + $perPage, $totalMembers); ?> de <?php echo $totalMembers; ?> miembros</p>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="px-3 py-1.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </a>
                <?php endif; ?>
                
                <span class="px-4 py-1.5 rounded-lg bg-primary/20 border border-primary/30 text-sm font-medium"><?php echo $page; ?> / <?php echo $totalPages; ?></span>
                
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="px-3 py-1.5 rounded-lg bg-primary/10 border border-primary/20 hover:bg-primary/20 transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php elseif ($action === 'create' || $action === 'edit'): ?>
    <!-- Form -->
    <div class="cyber-card p-6 md:p-8 max-w-4xl">
        <form method="POST" class="space-y-6">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo $editMember['id']; ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre Completo -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($editMember['nombre_completo'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" required />
                </div>

                <!-- Nombre Masónico -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Nombre Masónico *</label>
                    <input type="text" name="nombre_masonico" value="<?php echo htmlspecialchars($editMember['nombre_masónico'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" required />
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Email *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($editMember['email'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" required />
                </div>

                <?php if ($action === 'create'): ?>
                <!-- Password -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Contraseña *</label>
                    <input type="password" name="password" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" required minlength="8" />
                </div>
                <?php endif; ?>

                <!-- Grado Masónico -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Grado Masónico</label>
                    <select name="grado_masonico" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100">
                        <option value="Aprendiz" <?php echo ($editMember['grado_masónico'] ?? '') === 'Aprendiz' ? 'selected' : ''; ?>>Aprendiz</option>
                        <option value="Compañero" <?php echo ($editMember['grado_masónico'] ?? '') === 'Compañero' ? 'selected' : ''; ?>>Compañero</option>
                        <option value="Maestro" <?php echo ($editMember['grado_masónico'] ?? '') === 'Maestro' ? 'selected' : ''; ?>>Maestro</option>
                        <option value="Past Master" <?php echo ($editMember['grado_masónico'] ?? '') === 'Past Master' ? 'selected' : ''; ?>>Past Master</option>
                    </select>
                </div>

                <!-- Estado -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Estado</label>
                    <select name="estado" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100">
                        <option value="Activo" <?php echo ($editMember['estado'] ?? 'Activo') === 'Activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="Inactivo" <?php echo ($editMember['estado'] ?? '') === 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                        <option value="Suspendido" <?php echo ($editMember['estado'] ?? '') === 'Suspendido' ? 'selected' : ''; ?>>Suspendido</option>
                    </select>
                </div>

                <!-- Fecha de Iniciación -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Fecha de Iniciación</label>
                    <input type="date" name="fecha_iniciacion" value="<?php echo htmlspecialchars($editMember['fecha_iniciacion'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" />
                </div>

                <!-- Teléfono -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Teléfono</label>
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($editMember['telefono'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" />
                </div>

                <!-- Ocupación -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Ocupación</label>
                    <input type="text" name="ocupacion" value="<?php echo htmlspecialchars($editMember['ocupacion'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" />
                </div>

                <!-- Fecha de Nacimiento -->
                <div class="space-y-2">
                    <label class="text-primary/80 text-[10px] uppercase tracking-[0.2em] font-cyber">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" value="<?php echo htmlspecialchars($editMember['fecha_nacimiento'] ?? ''); ?>" class="input-cyber w-full rounded-xl py-3 px-4 text-slate-100" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-primary/10">
                <a href="members.php" class="px-6 py-3 rounded-xl border border-primary/20 hover:bg-primary/10 transition-colors text-sm font-medium">
                    Cancelar
                </a>
                <button type="submit" class="btn-cyber px-8 py-3 rounded-xl text-primary font-bold font-cyber tracking-wider text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm"><?php echo $action === 'create' ? 'add' : 'check'; ?></span>
                    <span><?php echo $action === 'create' ? 'Registrar' : 'Actualizar'; ?></span>
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<style>
.input-cyber {
    background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
    border: 1px solid rgba(244, 192, 37, 0.3);
    transition: all 0.4s ease;
    color: #f4c025 !important;
}
.input-cyber::placeholder { color: #666 !important; }
.input-cyber:focus {
    border-color: #f4c025;
    box-shadow: 0 0 25px rgba(244, 192, 37, 0.4);
    outline: none;
    background: linear-gradient(135deg, #222 0%, #111 100%);
}
.btn-cyber {
    background: linear-gradient(135deg, rgba(244, 192, 37, 0.25) 0%, rgba(244, 192, 37, 0.08) 100%);
    border: 1px solid rgba(244, 192, 37, 0.5);
    transition: all 0.4s ease;
}
.btn-cyber:hover {
    background: linear-gradient(135deg, rgba(244, 192, 37, 0.4) 0%, rgba(244, 192, 37, 0.15) 100%);
    border-color: rgba(244, 192, 37, 0.8);
    box-shadow: 0 0 40px rgba(244, 192, 37, 0.4);
    transform: translateY(-2px);
}
</style>

<?php include 'includes/footer.php'; ?>
