<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-heartbeat mr-2"></i>Recetas Recomendadas según tu Perfil</h3>
                <p class="mb-0" style="opacity:0.9;">Filtradas automáticamente respetando tus alergias, intolerancias, tipo de dieta y objetivo de salud</p>
            </div>
            <a href="<?= base_url('perfil'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-user-edit mr-1"></i> Editar mi Perfil
            </a>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;">
                <div><span class="text-muted small">Dieta:</span> <strong class="text-capitalize text-success"><?= esc($condiciones['tipo_dieta'] ?? 'Sin definir'); ?></strong></div>
                <div><span class="text-muted small">Alergias:</span> <strong class="text-capitalize text-danger"><?= esc($condiciones['alergias'] ?? 'Ninguna'); ?></strong></div>
                <div><span class="text-muted small">Intolerancias:</span> <strong class="text-capitalize text-warning"><?= esc($condiciones['intolerancias'] ?? 'Ninguna'); ?></strong></div>
                <div><span class="text-muted small">Condición:</span> <strong class="text-capitalize text-primary"><?= esc($condiciones['condiciones_medicas'] ?? 'Ninguna'); ?></strong></div>
            </div>
        </div>

        <div class="row">
            <?php foreach (($recetas ?? []) as $r): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card nutri-card h-100 d-flex flex-column" style="overflow:hidden;">
                        <?php if (!empty($r['imagen_url'])): ?>
                            <img src="<?= esc($r['imagen_url']); ?>" alt="<?= esc($r['titulo']); ?>" style="width:100%;height:165px;object-fit:cover;">
                        <?php endif; ?>
                        <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between">
                            <span class="badge badge-success px-2 py-1"><?= esc($r['categoria']); ?></span>
                            <span class="badge badge-info text-capitalize px-2 py-1"><?= esc($r['tipo_dieta']); ?></span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="font-weight-bold text-dark mb-2"><?= esc($r['titulo']); ?></h5>
                            <p class="small text-muted mb-3" style="white-space:pre-line;"><?= esc(mb_strimwidth((string) $r['ingredientes'], 0, 120, '...')); ?></p>
                            <div class="d-flex justify-content-between text-center rounded p-2 mb-3" style="background:#f0fdf4;border:1px solid #dcfce7;">
                                <div><div class="font-weight-bold text-success"><?= (int) $r['calorias']; ?></div><small class="text-muted">kcal</small></div>
                                <div><div class="font-weight-bold"><?= $r['proteinas']; ?>g</div><small class="text-muted">Prot</small></div>
                                <div><div class="font-weight-bold"><?= $r['carbohidratos']; ?>g</div><small class="text-muted">Carb</small></div>
                                <div><div class="font-weight-bold"><?= $r['grasas']; ?>g</div><small class="text-muted">Grasa</small></div>
                            </div>
                            <button type="button" class="btn btn-success btn-sm mt-auto font-weight-bold" onclick="agregarRecetaPerfil('<?= esc($r['titulo'], 'js'); ?>', '<?= esc($r['categoria'], 'js'); ?>')">
                                <i class="fas fa-calendar-plus mr-1"></i> Agregar al Planificador
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>

<script>
function agregarRecetaPerfil(titulo, categoria) {
    const mapC = { 'Desayuno': 'desayuno', 'Almuerzo': 'almuerzo', 'Cena': 'cena', 'Snack': 'desayuno' };
    const defC = mapC[categoria] || 'almuerzo';
    Swal.fire({
        title: 'Agregar al Plan Semanal',
        html: `<p class="small font-weight-bold">${titulo}</p>
            <select id="sp_dia" class="form-control mb-2"><option>Lunes</option><option>Martes</option><option>Miércoles</option><option>Jueves</option><option>Viernes</option><option>Sábado</option><option>Domingo</option></select>
            <select id="sp_com" class="form-control"><option value="desayuno" ${defC==='desayuno'?'selected':''}>Desayuno</option><option value="almuerzo" ${defC==='almuerzo'?'selected':''}>Almuerzo</option><option value="cena" ${defC==='cena'?'selected':''}>Cena</option></select>`,
        showCancelButton: true, confirmButtonText: 'Guardar', confirmButtonColor: '#0f766e',
        preConfirm: () => ({ dia: document.getElementById('sp_dia').value, comida: document.getElementById('sp_com').value })
    }).then(r => {
        if (!r.isConfirmed) return;
        const fd = new FormData(); fd.append('dia', r.value.dia); fd.append('comida', r.value.comida); fd.append('titulo', titulo);
        fetch('<?= base_url('planificador/agregar-receta'); ?>', { method: 'POST', body: fd })
            .then(x => x.json()).then(d => Swal.fire(d.ok ? '¡Agregada!' : 'Error', d.message, d.ok ? 'success' : 'error'));
    });
}
</script>
