<?php
$dias_semana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
$porDia = [];
foreach (($planificacion ?? []) as $row) {
    $d = $row['dia'] ?? '';
    if ($d !== '') {
        $porDia[$d] = $row;
    }
}
?>
<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-calendar-alt mr-2"></i>Planificador Semanal de Comidas</h3>
                <p class="mb-0" style="opacity:0.9;">Organiza tu desayuno, almuerzo y cena de lunes a domingo, marca tus días cumplidos y exporta tu menú a PDF</p>
            </div>
            <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap:8px;">
                <a href="<?= base_url('recetas-basadas-a-la-planificacion'); ?>" class="btn btn-light btn-sm font-weight-bold">
                    <i class="fas fa-utensils mr-1"></i> Elegir del Recetario
                </a>
                <a href="<?= base_url('planificador/exportar-pdf'); ?>" target="_blank" class="btn btn-danger btn-sm font-weight-bold">
                    <i class="fas fa-file-pdf mr-1"></i> Exportar PDF
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')); ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('errors')); ?></div>
        <?php endif; ?>

        <div class="card nutri-card mb-4">
            <div class="card-header bg-white font-weight-bold"><i class="fas fa-edit mr-2 text-success"></i>Editar Menú de la Semana</div>
            <div class="card-body">
                <form method="post" action="<?= base_url('planificador/guardar_planificacion'); ?>">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-3">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width:12%;">Día</th>
                                    <th style="width:29%;">Desayuno</th>
                                    <th style="width:29%;">Almuerzo</th>
                                    <th style="width:30%;">Cena</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dias_semana as $dia):
                                    $actual = $porDia[$dia] ?? [];
                                ?>
                                    <tr>
                                        <td class="font-weight-bold text-dark"><?= esc($dia); ?></td>
                                        <td><input type="text" class="form-control form-control-sm" name="planificacion[<?= esc($dia); ?>][desayuno]" value="<?= esc($actual['desayuno'] ?? ''); ?>" placeholder="Ej: Huevos pericos con arepa"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="planificacion[<?= esc($dia); ?>][almuerzo]" value="<?= esc($actual['almuerzo'] ?? ''); ?>" placeholder="Ej: Pechuga con quinua y brócoli"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="planificacion[<?= esc($dia); ?>][cena]" value="<?= esc($actual['cena'] ?? ''); ?>" placeholder="Ej: Crema de ahuyama con pollo"></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn btn-success font-weight-bold px-4" style="background:#0f766e;border-color:#0f766e;">
                            <i class="fas fa-save mr-1"></i> Guardar Planificación Semanal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-check-double mr-2 text-success"></i>Resumen y Seguimiento de Cumplimiento</h5>
        <div class="row">
            <?php $hayPlanes = false; ?>
            <?php foreach ($dias_semana as $dia):
                if (empty($porDia[$dia])) continue;
                $comidas = $porDia[$dia];
                if (empty($comidas['desayuno']) && empty($comidas['almuerzo']) && empty($comidas['cena'])) continue;
                $hayPlanes = true;
                $cumplido = !empty($comidas['realizado']);
            ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card nutri-card h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <strong class="text-dark"><?= esc($comidas['dia']); ?></strong>
                            <span class="badge <?= $cumplido ? 'badge-success' : 'badge-warning'; ?> px-2 py-1">
                                <?= $cumplido ? 'Cumplido' : 'Pendiente'; ?>
                            </span>
                        </div>
                        <div class="card-body small">
                            <div class="mb-2"><strong class="text-success">Desayuno:</strong> <?= esc($comidas['desayuno'] ?: '—'); ?></div>
                            <div class="mb-2"><strong class="text-primary">Almuerzo:</strong> <?= esc($comidas['almuerzo'] ?: '—'); ?></div>
                            <div class="mb-3"><strong class="text-info">Cena:</strong> <?= esc($comidas['cena'] ?: '—'); ?></div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <form method="post" action="<?= base_url('planificador/marcar_realizado/' . (int) $comidas['id']); ?>" class="m-0">
                                    <input type="hidden" name="dia" value="<?= esc($comidas['dia']); ?>">
                                    <input type="hidden" name="realizado" value="<?= $cumplido ? '0' : '1'; ?>">
                                    <button type="submit" class="btn btn-sm <?= $cumplido ? 'btn-outline-secondary' : 'btn-outline-success'; ?>">
                                        <i class="fas <?= $cumplido ? 'fa-undo' : 'fa-check'; ?> mr-1"></i>
                                        <?= $cumplido ? 'Marcar pendiente' : 'Marcar cumplido'; ?>
                                    </button>
                                </form>
                                <a href="<?= base_url('planificador/eliminar/' . (int) $comidas['user_id'] . '/' . urlencode($comidas['dia']) . '/' . (int) $comidas['id']); ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Eliminar el plan de <?= esc($comidas['dia']); ?>?');" title="Eliminar día">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$hayPlanes): ?>
                <div class="col-12">
                    <div class="alert alert-info small">Aún no tienes comidas planificadas. Escribe tus comidas en la tabla superior o agrégalas en 1 clic desde el <strong>Recetario Saludable</strong>.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>
