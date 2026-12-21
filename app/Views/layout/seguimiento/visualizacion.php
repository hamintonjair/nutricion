<?php
$ultimo = $datosProgresoRestantes[0] ?? null;
$primero = !empty($datosProgresoRestantes) ? end($datosProgresoRestantes) : null;
$diffPeso = ($ultimo && $primero) ? round((float) $ultimo['peso'] - (float) $primero['peso'], 1) : 0;
?>
<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-chart-line mr-2"></i>Evolución y Progreso Corporal</h3>
                <p class="mb-0" style="opacity:0.9;">Visualiza tu tendencia de peso, grasa corporal y masa muscular a lo largo del tiempo</p>
            </div>
            <a href="<?= base_url('seguimiento'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-plus mr-1"></i> Nuevo Registro
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')); ?></div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-2">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Peso Actual</small>
                    <h3 class="font-weight-bold text-success mb-0"><?= $ultimo ? esc($ultimo['peso']) . ' kg' : '—'; ?></h3>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Cambio Total</small>
                    <h3 class="font-weight-bold <?= $diffPeso <= 0 ? 'text-primary' : 'text-warning'; ?> mb-0">
                        <?= $ultimo ? (($diffPeso > 0 ? '+' : '') . $diffPeso . ' kg') : '—'; ?>
                    </h3>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Última Grasa</small>
                    <h3 class="font-weight-bold text-info mb-0"><?= ($ultimo && $ultimo['grasa_corporal'] !== null) ? esc($ultimo['grasa_corporal']) . '%' : '—'; ?></h3>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Masa Muscular</small>
                    <h3 class="font-weight-bold text-dark mb-0"><?= ($ultimo && $ultimo['masa_muscular'] !== null) ? esc($ultimo['masa_muscular']) : '—'; ?></h3>
                </div>
            </div>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-header bg-white font-weight-bold"><i class="fas fa-chart-area mr-2 text-success"></i>Gráfico de Evolución</div>
            <div class="card-body">
                <div style="height:310px;">
                    <canvas id="chartPeso"></canvas>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-header bg-white font-weight-bold"><i class="fas fa-table mr-2 text-primary"></i>Historial de Mediciones</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaProgreso" class="table table-striped table-bordered align-middle" style="width:100%;">
                        <thead class="thead-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Peso (kg)</th>
                                <th>Grasa Corporal (%)</th>
                                <th>Masa Muscular</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datosProgresoRestantes as $dato): ?>
                                <tr>
                                    <td class="font-weight-bold"><?= esc($dato['fecha_registro']); ?></td>
                                    <td class="text-success font-weight-bold"><?= esc($dato['peso']); ?> kg</td>
                                    <td><?= $dato['grasa_corporal'] !== null ? esc($dato['grasa_corporal']) . '%' : '—'; ?></td>
                                    <td><?= $dato['masa_muscular'] !== null ? esc($dato['masa_muscular']) : '—'; ?></td>
                                    <td class="text-center">
                                        <form action="<?= base_url('eliminar-progreso'); ?>" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= (int) $dato['id']; ?>">
                                            <input type="hidden" name="user_id" value="<?= (int) $dato['user_id']; ?>">
                                            <input type="hidden" name="fecha_registro" value="<?= esc($dato['fecha_registro']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta medición?');" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartPeso').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($fechas ?? []); ?>,
            datasets: [
                {
                    label: 'Peso (kg)',
                    data: <?= json_encode($pesos ?? []); ?>,
                    borderColor: '#0f766e',
                    backgroundColor: 'rgba(15, 118, 110, 0.12)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 4
                },
                {
                    label: 'Grasa Corporal (%)',
                    data: <?= json_encode($grasas ?? []); ?>,
                    borderColor: '#f59e0b',
                    backgroundColor: 'transparent',
                    tension: 0.3,
                    borderDash: [5, 4],
                    pointRadius: 3
                },
                {
                    label: 'Masa Muscular',
                    data: <?= json_encode($masas ?? []); ?>,
                    borderColor: '#2563eb',
                    backgroundColor: 'transparent',
                    tension: 0.3,
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: {
                y: { beginAtZero: false }
            }
        }
    });

    $('#tablaProgreso').DataTable({
        pageLength: 10,
        order: [[0, 'desc']],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json' }
    });
});
</script>
