<?php $res = $resultado ?? []; ?>
<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-robot mr-2"></i>Recomendaciones Inteligentes de Nutrición</h3>
                <p class="mb-0" style="opacity:0.9;">Motor activo: <strong><?= esc($res['fuente'] ?? 'Motor Nutricional Inteligente Local'); ?></strong></p>
            </div>
            <a href="<?= base_url('perfil'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-user-cog mr-1"></i> Actualizar mi Perfil
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">IMC Actual</small>
                    <h3 class="font-weight-bold text-success mb-0"><?= esc($res['imc'] ?? '—'); ?></h3>
                    <small class="text-muted"><?= esc($res['cat_imc'] ?? ''); ?></small>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Meta Calórica</small>
                    <h3 class="font-weight-bold text-primary mb-0"><?= (int) ($res['cal_objetivo'] ?? 0); ?></h3>
                    <small class="text-muted">kcal / día</small>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Macros Sugeridos</small>
                    <div class="font-weight-bold text-dark mt-1">P: <?= (int) ($res['prot_g'] ?? 0); ?>g &bull; C: <?= (int) ($res['carb_g'] ?? 0); ?>g &bull; G: <?= (int) ($res['gras_g'] ?? 0); ?>g</div>
                    <small class="text-muted">diarios</small>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card nutri-card p-3 text-center">
                    <small class="text-muted text-uppercase">Hidratación</small>
                    <h3 class="font-weight-bold text-info mb-0"><?= esc($res['agua_litros'] ?? '2.2'); ?> L</h3>
                    <small class="text-muted">agua diaria</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-clipboard-list mr-2 text-success"></i>Plan y Recomendaciones Personalizadas</div>
                    <div class="card-body">
                        <div style="white-space:pre-line;line-height:1.75;color:#1e293b;"><?= esc($res['texto'] ?? ''); ?></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="card nutri-card h-100">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-utensils mr-2 text-primary"></i>Menú Sugerido para Hoy (de tu catálogo)</div>
                    <div class="card-body">
                        <?php foreach (($res['menu_sugerido'] ?? []) as $cat => $rec): ?>
                            <div class="border rounded p-3 mb-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-success"><?= esc($cat); ?></span>
                                    <span class="small font-weight-bold text-success"><?= (int) $rec['calorias']; ?> kcal</span>
                                </div>
                                <div class="font-weight-bold text-dark"><?= esc($rec['titulo']); ?></div>
                                <div class="small text-muted mb-2">P: <?= $rec['proteinas']; ?>g &bull; C: <?= $rec['carbohidratos']; ?>g &bull; G: <?= $rec['grasas']; ?>g</div>
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="agregarMenuIa('<?= esc($rec['titulo'], 'js'); ?>', '<?= esc($cat, 'js'); ?>')">
                                    <i class="fas fa-calendar-plus mr-1"></i> Llevar al Planificador
                                </button>
                            </div>
                        <?php endforeach; ?>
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

<script>
function agregarMenuIa(titulo, cat) {
    const mapC = { 'Desayuno': 'desayuno', 'Almuerzo': 'almuerzo', 'Cena': 'cena', 'Snack': 'desayuno' };
    const fd = new FormData();
    fd.append('dia', 'Lunes');
    fd.append('comida', mapC[cat] || 'almuerzo');
    fd.append('titulo', titulo);
    fetch('<?= base_url('planificador/agregar-receta'); ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => Swal.fire(d.ok ? '¡Listo!' : 'Error', d.message, d.ok ? 'success' : 'error'));
}
</script>
