<?php
$pesoU = (float) ($user['peso'] ?? 0);
$altM = ((float) ($user['altura'] ?? 0)) / 100;
$imc = ($pesoU > 0 && $altM > 0) ? round($pesoU / ($altM * $altM), 1) : null;
$catImc = $imc === null ? 'Completa tu perfil' : ($imc < 18.5 ? 'Bajo peso' : ($imc < 25 ? 'Peso saludable' : ($imc < 30 ? 'Sobrepeso' : 'Obesidad')));
$fechasGraf = array_map(static fn($r) => $r['fecha_registro'], $ultimos_progresos ?? []);
$pesosGraf = array_map(static fn($r) => (float) $r['peso'], $ultimos_progresos ?? []);
?>
<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white">¡Hola, <?= esc($user['nombre'] ?? 'Usuario'); ?>!</h3>
                <p class="mb-0" style="opacity:0.9;">Resumen diario de tu plan nutricional, progreso corporal y metas de hoy (<?= esc($dia_hoy); ?>)</p>
            </div>
            <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap:8px;">
                <a href="<?= base_url('seguimiento'); ?>" class="btn btn-light btn-sm font-weight-bold">
                    <i class="fas fa-weight mr-1"></i> Registrar Peso
                </a>
                <a href="<?= base_url('sugerencias-ia'); ?>" class="btn btn-warning btn-sm font-weight-bold text-dark">
                    <i class="fas fa-robot mr-1"></i> Recomendaciones IA
                </a>
            </div>
        </div>

        <!-- KPIs Personales -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card nutri-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase font-weight-bold">Peso / IMC</small>
                            <h3 class="font-weight-bold text-dark mb-0"><?= $pesoU > 0 ? $pesoU . ' kg' : '—'; ?></h3>
                            <small class="text-success font-weight-bold"><?= $imc !== null ? 'IMC ' . $imc . ' (' . $catImc . ')' : $catImc; ?></small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:#ccfbf1;color:#0f766e;">
                            <i class="fas fa-heartbeat fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card nutri-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase font-weight-bold">Meta Diaria</small>
                            <h3 class="font-weight-bold text-primary mb-0"><?= (int) ($user['calorias_diarias'] ?? 0); ?> <small style="font-size:13px;">kcal</small></h3>
                            <small class="text-muted">P: <?= (int) ($user['proteinas_diarias'] ?? 0); ?>g &bull; C: <?= (int) ($user['carbohidratos_diarios'] ?? 0); ?>g &bull; G: <?= (int) ($user['grasas_diarias'] ?? 0); ?>g</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:#e0f2fe;color:#0284c7;">
                            <i class="fas fa-fire fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card nutri-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase font-weight-bold">Plan Semanal</small>
                            <h3 class="font-weight-bold text-success mb-0"><?= (int) $dias_cumplidos; ?> / <?= (int) $dias_planificados; ?></h3>
                            <small class="text-muted">días cumplidos esta semana</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:#dcfce7;color:#15803d;">
                            <i class="fas fa-calendar-check fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card nutri-card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase font-weight-bold">Objetivo y Dieta</small>
                            <div class="font-weight-bold text-dark text-capitalize mt-1" style="font-size:15px;"><?= esc($user['objetivo_salud'] ?: 'Mantener salud'); ?></div>
                            <small class="text-muted text-capitalize">Dieta: <?= esc($user['tipo_dieta'] ?: 'Equilibrada'); ?></small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:#fef3c7;color:#b45309;">
                            <i class="fas fa-bullseye fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Menú de Hoy -->
            <div class="col-lg-5 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-utensils mr-2 text-success"></i>Tu Menú de Hoy (<?= esc($dia_hoy); ?>)</span>
                        <a href="<?= base_url('planificar-comidas'); ?>" class="btn btn-xs btn-outline-success">Editar Plan</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($menu_hoy)): ?>
                            <div class="p-3 rounded bg-light mb-2">
                                <small class="text-success font-weight-bold text-uppercase d-block">Desayuno</small>
                                <div><?= esc($menu_hoy['desayuno'] ?: 'Sin definir'); ?></div>
                            </div>
                            <div class="p-3 rounded bg-light mb-2">
                                <small class="text-primary font-weight-bold text-uppercase d-block">Almuerzo</small>
                                <div><?= esc($menu_hoy['almuerzo'] ?: 'Sin definir'); ?></div>
                            </div>
                            <div class="p-3 rounded bg-light mb-3">
                                <small class="text-info font-weight-bold text-uppercase d-block">Cena</small>
                                <div><?= esc($menu_hoy['cena'] ?: 'Sin definir'); ?></div>
                            </div>
                            <a href="<?= base_url('planificador/exportar-pdf'); ?>" target="_blank" class="btn btn-outline-danger btn-sm btn-block">
                                <i class="fas fa-file-pdf mr-1"></i> Descargar Plan Semanal en PDF
                            </a>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-calendar-plus fa-2x mb-2 text-success"></i>
                                <p class="small mb-3">Aún no has asignado comidas para hoy (<?= esc($dia_hoy); ?>).</p>
                                <a href="<?= base_url('recetas-basadas-a-la-planificacion'); ?>" class="btn btn-success btn-sm">
                                    <i class="fas fa-utensils mr-1"></i> Explorar Recetario Colombiano
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Gráfico rápido de evolución de peso -->
            <div class="col-lg-7 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-line mr-2 text-primary"></i>Evolución Reciente de Peso</span>
                        <a href="<?= base_url('progreso'); ?>" class="btn btn-xs btn-outline-primary">Ver historial</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($fechasGraf)): ?>
                            <div style="height:240px;">
                                <canvas id="chartDashPeso"></canvas>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-chart-area fa-2x mb-2 text-primary"></i>
                                <p class="small mb-3">Registra tu primer peso para visualizar tu curva de progreso.</p>
                                <a href="<?= base_url('seguimiento'); ?>" class="btn btn-primary btn-sm">Registrar Peso Ahora</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos rápidos + Recetas sugeridas -->
        <div class="card nutri-card mb-4">
            <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star mr-2 text-warning"></i>Recetas Recomendadas para Ti</span>
                <a href="<?= base_url('recetas-basadas-a-la-planificacion'); ?>" class="btn btn-xs btn-outline-success">Ver las 50 recetas</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach (($recetas_sugeridas ?? []) as $r): ?>
                        <div class="col-md-4 mb-2">
                            <div class="border rounded p-3 h-100 bg-light d-flex flex-column">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="badge badge-success"><?= esc($r['categoria']); ?></span>
                                    <small class="font-weight-bold text-success"><?= (int) $r['calorias']; ?> kcal</small>
                                </div>
                                <div class="font-weight-bold text-dark mb-1"><?= esc($r['titulo']); ?></div>
                                <small class="text-muted mb-2">P: <?= $r['proteinas']; ?>g &bull; C: <?= $r['carbohidratos']; ?>g &bull; G: <?= $r['grasas']; ?>g</small>
                                <a href="<?= base_url('recetas-basadas-a-la-planificacion'); ?>" class="small font-weight-bold mt-auto" style="color:#0f766e;">Ver preparación &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>

<?php if (!empty($fechasGraf)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartDashPeso').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($fechasGraf); ?>,
            datasets: [{
                label: 'Peso (kg)',
                data: <?= json_encode($pesosGraf); ?>,
                borderColor: '#0f766e',
                backgroundColor: 'rgba(15, 118, 110, 0.14)',
                tension: 0.35,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
});
</script>
<?php endif; ?>
