<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-weight mr-2"></i>Registrar Progreso Corporal</h3>
                <p class="mb-0" style="opacity:0.9;">Registra tu peso actual (y opcionalmente grasa corporal y masa muscular) para ver tu evolución gráfica</p>
            </div>
            <a href="<?= base_url('progreso'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-chart-line mr-1"></i> Ver Mis Gráficos
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7 mb-4">
                <div class="card nutri-card">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-plus-circle mr-2 text-success"></i>Nuevo Control de Medición</div>
                    <div class="card-body p-4">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')); ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('errors')); ?></div>
                        <?php endif; ?>

                        <form action="<?= base_url('seguimiento/guardar'); ?>" method="post">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold">Fecha del registro *</label>
                                    <input type="date" class="form-control" name="fecha_registro" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold">Peso actual (kg) *</label>
                                    <input type="number" step="0.1" min="20" max="300" class="form-control" name="peso" placeholder="Ej: 68.5" value="<?= !empty($ultimo['peso']) ? esc($ultimo['peso']) : ''; ?>" required>
                                    <small class="text-muted">Al guardar también actualiza tu peso en el perfil.</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold">Grasa Corporal (%) <span class="badge badge-light text-muted">Opcional</span></label>
                                    <input type="number" step="0.1" min="3" max="65" class="form-control" name="grasa_corporal" placeholder="Ej: 22.4">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold">Masa Muscular (kg o %) <span class="badge badge-light text-muted">Opcional</span></label>
                                    <input type="number" step="0.1" min="5" max="100" class="form-control" name="masa_muscular" placeholder="Ej: 36.2">
                                </div>
                            </div>

                            <div class="text-right mt-3">
                                <button type="submit" class="btn btn-success font-weight-bold px-4" style="background:#0f766e;border-color:#0f766e;">
                                    <i class="fas fa-save mr-1"></i> Guardar Progreso
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-history mr-2 text-primary"></i>Último Registro Guardado</div>
                    <div class="card-body">
                        <?php if (!empty($ultimo)): ?>
                            <div class="small text-muted mb-2"><i class="far fa-calendar mr-1"></i>Fecha: <strong><?= esc($ultimo['fecha_registro']); ?></strong></div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Peso registrado</span>
                                <strong class="text-success"><?= esc($ultimo['peso']); ?> kg</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Grasa corporal</span>
                                <strong><?= $ultimo['grasa_corporal'] !== null ? esc($ultimo['grasa_corporal']) . '%' : '—'; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span>Masa muscular</span>
                                <strong><?= $ultimo['masa_muscular'] !== null ? esc($ultimo['masa_muscular']) : '—'; ?></strong>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0">Aún no tienes mediciones registradas. Ingresa tu primer peso para comenzar tu historial.</p>
                        <?php endif; ?>
                        <div class="alert alert-info small mt-3 mb-0">
                            <strong>Consejo:</strong> Pésate siempre a la misma hora (preferiblemente en ayunas, 1 vez por semana) para obtener tendencias reales.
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
