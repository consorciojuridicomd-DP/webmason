        </main>
    </div>

    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="fixed inset-0 z-50 lg:hidden hidden">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" onclick="toggleSidebar()"></div>
        <div class="absolute inset-y-0 left-0 w-80 cyber-card overflow-y-auto">
            <div class="p-6 border-b border-primary/10 flex items-center justify-between sticky top-0 bg-[#0a0a0f] z-10">
                <div class="flex items-center gap-3">
                    <div class="size-10">
                        <img alt="Logo Masónico" class="w-full h-full object-contain masonic-logo-glow" src="../logo/logom.png" />
                    </div>
                    <span class="text-slate-100 text-sm font-bold font-cyber uppercase">Menú</span>
                </div>
                <button onclick="toggleSidebar()" class="text-primary/70 hover:text-primary p-2 rounded-lg hover:bg-primary/10 transition-colors">
                    <span class="material-symbols-outlined text-2xl">close</span>
                </button>
            </div>
            <nav class="py-4 px-2 space-y-1">
                <p class="px-4 text-[9px] uppercase tracking-wider text-slate-500 font-cyber mb-2 mt-2">Administración</p>

                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-primary/10 hover:border-primary transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'bg-primary/15 border-primary' : ''; ?>">
                    <span class="material-symbols-outlined text-primary text-xl flex-shrink-0">dashboard</span>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <a href="members.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-primary/10 hover:border-primary transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'members.php' ? 'bg-primary/15 border-primary' : ''; ?>">
                    <span class="material-symbols-outlined text-primary text-xl flex-shrink-0">people</span>
                    <span class="text-sm font-medium">Miembros</span>
                </a>

                <a href="activity-log.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-primary/10 hover:border-primary transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'activity-log.php' ? 'bg-primary/15 border-primary' : ''; ?>">
                    <span class="material-symbols-outlined text-primary text-xl flex-shrink-0">history</span>
                    <span class="text-sm font-medium">Actividad</span>
                </a>

                <div class="border-t border-primary/10 my-4"></div>
                <p class="px-4 text-[9px] uppercase tracking-wider text-slate-500 font-cyber mb-2">Enlaces Rápidos</p>

                <a href="/index.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-primary/10 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-primary text-xl flex-shrink-0">public</span>
                    <span class="text-sm font-medium">Portal Público</span>
                </a>
                <a href="/simbolismo.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-primary/10 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-primary text-xl flex-shrink-0">auto_stories</span>
                    <span class="text-sm font-medium">Simbolismo</span>
                </a>

                <div class="border-t border-primary/10 mt-4 pt-4">
                    <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-lg border-l-2 border-transparent hover:bg-red-500/10 hover:border-red-500 transition-all">
                        <span class="material-symbols-outlined text-red-400 text-xl flex-shrink-0">logout</span>
                        <span class="text-sm font-medium text-red-400">Cerrar Sesión</span>
                    </a>
                </div>
            </nav>

            <!-- User info in mobile -->
            <div class="p-4 border-t border-primary/10 sticky bottom-0 bg-[#0a0a0f]">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-primary/5 border border-primary/10">
                    <div class="size-10 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-primary text-lg">account_circle</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-200 text-sm font-medium truncate"><?php echo isset($user) ? sanitize($user['nombre_masónico']) : 'Hermano'; ?></p>
                        <p class="text-slate-500 text-xs truncate"><?php echo isset($user) ? sanitize($user['grado_masónico']) : ''; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            sidebar.classList.toggle('hidden');
        }

        // Flash messages auto-hide
        setTimeout(() => {
            const flash = document.querySelector('.flash-message');
            if (flash) {
                flash.style.opacity = '0';
                flash.style.transform = 'translateY(-10px)';
                setTimeout(() => flash.remove(), 300);
            }
        }, 5000);
    </script>
</body>
</html>
