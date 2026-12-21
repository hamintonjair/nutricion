<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-shield-alt mr-2"></i>Panel de Administración</h3>
                <p class="mb-0" style="opacity:0.9;">Control central de usuarios, catálogo nutricional propio, API de IA, correo y marca</p>
            </div>
            <div class="mt-2 mt-md-0">
                <a href="<?= base_url('admin/configuracion'); ?>" class="btn btn-light btn-sm font-weight-bold">
                    <i class="fas fa-sliders-h mr-1"></i> Configurar APIs y Marca
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card nutri-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small font-weight-bold text-uppercase">Usuarios</div>
                            <h2 class="mb-0 font-weight-bold text-dark"><?= (int) $total_usuarios; ?></h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#ccfbf1;color:#0f766e;">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <a href="<?= base_url('admin/usuarios'); ?>" class="small mt-2 d-inline-block" style="color:#0f766e;">Gestionar usuarios &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card nutri-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small font-weight-bold text-uppercase">Recetas Propias</div>
                            <h2 class="mb-0 font-weight-bold text-dark"><?= (int) $total_recetas; ?></h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dcfce7;color:#15803d;">
                            <i class="fas fa-utensils fa-lg"></i>
                        </div>
                    </div>
                    <a href="<?= base_url('admin/recetas'); ?>" class="small mt-2 d-inline-block text-success">Administrar recetario &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card nutri-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small font-weight-bold text-uppercase">Alimentos Base</div>
                            <h2 class="mb-0 font-weight-bold text-dark"><?= (int) $total_alimentos; ?></h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#fef3c7;color:#b45309;">
                            <i class="fas fa-apple-alt fa-lg"></i>
                        </div>
                    </div>
                    <a href="<?= base_url('admin/alimentos'); ?>" class="small mt-2 d-inline-block text-warning">Administrar alimentos &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card nutri-card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small font-weight-bold text-uppercase">Planes / Progreso</div>
                            <h2 class="mb-0 font-weight-bold text-dark"><?= (int) $total_planes; ?> / <?= (int) $total_progreso; ?></h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#e0f2fe;color:#0369a1;">
                            <i class="fas fa-calendar-check fa-lg"></i>
                        </div>
                    </div>
                    <span class="small mt-2 text-muted">Registros acumulados</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-plug mr-2 text-success"></i>Estado de Servicios</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><i class="fas fa-database mr-2 text-success"></i>Catálogo Local (Sin Edamam)</span>
                            <span class="badge badge-success px-2 py-1">Activo (100% Local)</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><i class="fas fa-robot mr-2 text-primary"></i>Google Gemini IA</span>
                            <?php if (!empty($cfg['gemini_activo']) && !empty($cfg['has_gemini_key'])): ?>
                                <span class="badge badge-success px-2 py-1">Conectada (<?= esc($cfg['gemini_modelo']); ?>)</span>
                            <?php else: ?>
                                <span class="badge badge-info px-2 py-1">Motor Inteligente Local</span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span><i class="fas fa-envelope mr-2 text-warning"></i>Correo Electrónico</span>
                            <?php if (!empty($cfg['email_activo'])): ?>
                                <span class="badge badge-success px-2 py-1">Activo (<?= strtoupper(esc($cfg['email_proveedor'])); ?>)</span>
                            <?php else: ?>
                                <span class="badge badge-secondary px-2 py-1">Sin configurar</span>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('admin/configuracion'); ?>" class="btn btn-outline-success btn-sm btn-block mt-3">
                            <i class="fas fa-cog mr-1"></i> Ir a Configuración de APIs y Correo
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user-clock mr-2 text-primary"></i>Últimos Usuarios Registrados</span>
                        <a href="<?= base_url('admin/usuarios'); ?>" class="btn btn-sm btn-outline-primary">Ver todos</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Objetivo</th>
                                        <th>Dieta</th>
                                        <th>Rol</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ultimos_usuarios as $u): ?>
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold"><?= esc(trim(($u['nombre'] ?? '') . ' ' . ($u['apellidos'] ?? ''))); ?></div>
                                                <small class="text-muted"><?= esc($u['email']); ?></small>
                                            </td>
                                            <td class="text-capitalize"><?= esc($u['objetivo_salud'] ?: 'Sin definir'); ?></td>
                                            <td class="text-capitalize"><?= esc($u['tipo_dieta'] ?: 'Sin definir'); ?></td>
                                            <td>
                                                <span class="badge <?= ($u['rol'] ?? 'usuario') === 'admin' ? 'badge-success' : 'badge-secondary'; ?>">
                                                    <?= strtoupper(esc($u['rol'] ?? 'usuario')); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>
