<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-utensils mr-2"></i>Recetario Saludable</h3>
                <p class="mb-0" style="opacity:0.9;">Busca recetas por ingredientes disponibles, filtra por dieta o categoría y agrégalas a tu plan semanal en 1 clic</p>
            </div>
            <a href="<?= base_url('planificar-comidas'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-calendar-alt mr-1"></i> Ir a mi Planificador
            </a>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-body">
                <form id="frmBuscarRecetas" class="row align-items-end">
                    <div class="col-md-5 form-group mb-md-0">
                        <label class="font-weight-bold small">Ingrediente o nombre de receta</label>
                        <input type="text" class="form-control" id="q_ingrediente" name="ingrediente" placeholder="Ej: pollo, avena, aguacate, salmón, lentejas...">
                    </div>
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="font-weight-bold small">Categoría</label>
                        <select class="form-control" id="q_categoria" name="categoria">
                            <option value="">Todas</option>
                            <option value="Desayuno">Desayuno</option>
                            <option value="Almuerzo">Almuerzo</option>
                            <option value="Cena">Cena</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group mb-md-0">
                        <label class="font-weight-bold small">Tipo de dieta</label>
                        <select class="form-control" id="q_dieta" name="dieta">
                            <option value="">Todas</option>
                            <option value="omnívora">Omnívora</option>
                            <option value="vegetariana">Vegetariana</option>
                            <option value="vegana">Vegana</option>
                            <option value="cetogenica">Cetogénica</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success btn-block font-weight-bold"><i class="fas fa-search mr-1"></i> Buscar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row" id="gridRecetas">
            <?php foreach ($recetas as $r): ?>
                <div class="col-lg-4 col-md-6 mb-4 receta-item">
                    <div class="card nutri-card h-100 d-flex flex-column">
                        <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between align-items-center">
                            <span class="badge badge-success px-2 py-1"><?= esc($r['categoria']); ?></span>
                            <span class="badge badge-info text-capitalize px-2 py-1"><?= esc($r['tipo_dieta']); ?></span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="font-weight-bold text-dark mb-2"><?= esc($r['titulo']); ?></h5>
                            <div class="small text-muted mb-3">
                                <i class="far fa-clock mr-1"></i><?= (int) $r['tiempo_min']; ?> min &bull;
                                <span class="text-capitalize"><i class="fas fa-bullseye mr-1"></i><?= esc($r['objetivo']); ?></span>
                            </div>
                            <div class="d-flex justify-content-between text-center rounded p-2 mb-3" style="background:#f0fdf4;border:1px solid #dcfce7;">
                                <div><div class="font-weight-bold text-success"><?= (int) $r['calorias']; ?></div><small class="text-muted">kcal</small></div>
                                <div><div class="font-weight-bold text-dark"><?= $r['proteinas']; ?>g</div><small class="text-muted">Prot</small></div>
                                <div><div class="font-weight-bold text-dark"><?= $r['carbohidratos']; ?>g</div><small class="text-muted">Carb</small></div>
                                <div><div class="font-weight-bold text-dark"><?= $r['grasas']; ?>g</div><small class="text-muted">Grasa</small></div>
                            </div>
                            <div class="mt-auto d-flex" style="gap:8px;">
                                <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick='verDetalleReceta(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                    <i class="fas fa-eye mr-1"></i> Ver Receta
                                </button>
                                <button type="button" class="btn btn-success btn-sm flex-fill" onclick="agregarAlPlan('<?= esc($r['titulo'], 'js'); ?>', '<?= esc($r['categoria'], 'js'); ?>')">
                                    <i class="fas fa-calendar-plus mr-1"></i> Al Plan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal Detalle Receta -->
    <div class="modal fade" id="modalDetalleReceta" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);">
                    <h5 class="modal-title font-weight-bold" id="dr_titulo">Detalle de Receta</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="dr_macros" class="alert alert-success small mb-3"></div>
                    <div class="row">
                        <div class="col-md-5">
                            <h6 class="font-weight-bold text-success"><i class="fas fa-shopping-basket mr-1"></i>Ingredientes</h6>
                            <div id="dr_ing" style="white-space:pre-line;" class="small bg-light p-3 rounded mb-3"></div>
                        </div>
                        <div class="col-md-7">
                            <h6 class="font-weight-bold text-primary"><i class="fas fa-list-ol mr-1"></i>Preparación</h6>
                            <div id="dr_prep" style="white-space:pre-line;" class="small bg-light p-3 rounded mb-3"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm font-weight-bold" id="dr_btn_plan"><i class="fas fa-calendar-plus mr-1"></i> Agregar al Planificador</button>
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
function verDetalleReceta(r) {
    document.getElementById('dr_titulo').textContent = r.titulo;
    document.getElementById('dr_macros').innerHTML = `<strong>${r.calorias} kcal</strong> &bull; Proteínas: ${r.proteinas}g &bull; Carbohidratos: ${r.carbohidratos}g &bull; Grasas: ${r.grasas}g &bull; Tiempo: ${r.tiempo_min} min &bull; Dieta: ${r.tipo_dieta}`;
    document.getElementById('dr_ing').textContent = r.ingredientes || '';
    document.getElementById('dr_prep').textContent = r.preparacion || '';
    document.getElementById('dr_btn_plan').onclick = function() {
        $('#modalDetalleReceta').modal('hide');
        agregarAlPlan(r.titulo, r.categoria);
    };
    $('#modalDetalleReceta').modal('show');
}

function agregarAlPlan(titulo, categoria) {
    const mapComida = { 'Desayuno': 'desayuno', 'Almuerzo': 'almuerzo', 'Cena': 'cena', 'Snack': 'desayuno' };
    const defaultComida = mapComida[categoria] || 'almuerzo';
    Swal.fire({
        title: 'Agregar al Planificador',
        html: `<div class="text-left">
            <p class="small text-muted mb-2"><strong>${titulo}</strong></p>
            <label class="small font-weight-bold">Día de la semana</label>
            <select id="sw_dia" class="form-control mb-2">
                <option>Lunes</option><option>Martes</option><option>Miércoles</option>
                <option>Jueves</option><option>Viernes</option><option>Sábado</option><option>Domingo</option>
            </select>
            <label class="small font-weight-bold">Tiempo de comida</label>
            <select id="sw_comida" class="form-control">
                <option value="desayuno" ${defaultComida==='desayuno'?'selected':''}>Desayuno</option>
                <option value="almuerzo" ${defaultComida==='almuerzo'?'selected':''}>Almuerzo</option>
                <option value="cena" ${defaultComida==='cena'?'selected':''}>Cena</option>
            </select>
        </div>`,
        showCancelButton: true,
        confirmButtonText: 'Guardar en mi Plan',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0f766e',
        preConfirm: () => ({ dia: document.getElementById('sw_dia').value, comida: document.getElementById('sw_comida').value })
    }).then(res => {
        if (!res.isConfirmed) return;
        const fd = new FormData();
        fd.append('dia', res.value.dia);
        fd.append('comida', res.value.comida);
        fd.append('titulo', titulo);
        fetch('<?= base_url('planificador/agregar-receta'); ?>', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => Swal.fire(d.ok ? '¡Agregada!' : 'Error', d.message, d.ok ? 'success' : 'error'));
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('frmBuscarRecetas').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('<?= base_url('recetas-buscar_recetas'); ?>', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                const grid = document.getElementById('gridRecetas');
                if (!res.recetas || res.recetas.length === 0) {
                    grid.innerHTML = '<div class="col-12"><div class="alert alert-warning">No encontramos recetas con esos filtros. Prueba con otro ingrediente.</div></div>';
                    return;
                }
                grid.innerHTML = res.recetas.map(r => {
                    const jsonR = JSON.stringify(r).replace(/'/g, '&#39;').replace(/"/g, '&quot;');
                    const escTit = (r.titulo || '').replace(/'/g, "\\'");
                    const escCat = (r.categoria || '').replace(/'/g, "\\'");
                    return `<div class="col-lg-4 col-md-6 mb-4"><div class="card nutri-card h-100 d-flex flex-column">
                        <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between">
                            <span class="badge badge-success px-2 py-1">${r.categoria}</span>
                            <span class="badge badge-info text-capitalize px-2 py-1">${r.tipo_dieta}</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="font-weight-bold text-dark mb-2">${r.titulo}</h5>
                            <div class="small text-muted mb-3"><i class="far fa-clock mr-1"></i>${r.tiempo_min} min &bull; ${r.objetivo}</div>
                            <div class="d-flex justify-content-between text-center rounded p-2 mb-3" style="background:#f0fdf4;border:1px solid #dcfce7;">
                                <div><div class="font-weight-bold text-success">${r.calorias}</div><small class="text-muted">kcal</small></div>
                                <div><div class="font-weight-bold text-dark">${r.proteinas}g</div><small class="text-muted">Prot</small></div>
                                <div><div class="font-weight-bold text-dark">${r.carbohidratos}g</div><small class="text-muted">Carb</small></div>
                                <div><div class="font-weight-bold text-dark">${r.grasas}g</div><small class="text-muted">Grasa</small></div>
                            </div>
                            <div class="mt-auto d-flex" style="gap:8px;">
                                <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick='verDetalleReceta(${jsonR})'><i class="fas fa-eye mr-1"></i> Ver Receta</button>
                                <button type="button" class="btn btn-success btn-sm flex-fill" onclick="agregarAlPlan('${escTit}','${escCat}')"><i class="fas fa-calendar-plus mr-1"></i> Al Plan</button>
                            </div>
                        </div></div></div>`;
                }).join('');
            });
    });
});
</script>
