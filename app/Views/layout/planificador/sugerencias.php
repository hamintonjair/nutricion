<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-utensils mr-2"></i>Recetario Saludable Colombiano &amp; Fit</h3>
                <p class="mb-0" style="opacity:0.9;">Explora <?= count($recetas); ?> recetas saludables con preparación completa paso a paso y agrégalas a tu plan semanal en 1 clic</p>
            </div>
            <a href="<?= base_url('planificar-comidas'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-calendar-alt mr-1"></i> Ir a mi Planificador
            </a>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-5 form-group mb-md-0">
                        <label class="font-weight-bold small">Buscar por ingrediente o nombre</label>
                        <input type="text" class="form-control" id="q_ingrediente" placeholder="Ej: ajiaco, arepa, pollo, aguacate, trucha, lentejas..." oninput="filtrarYPaginarRecetas(1)">
                    </div>
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="font-weight-bold small">Categoría</label>
                        <select class="form-control" id="q_categoria" onchange="filtrarYPaginarRecetas(1)">
                            <option value="">Todas</option>
                            <option value="Desayuno">Desayuno</option>
                            <option value="Almuerzo">Almuerzo</option>
                            <option value="Cena">Cena</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group mb-md-0">
                        <label class="font-weight-bold small">Tipo de dieta</label>
                        <select class="form-control" id="q_dieta" onchange="filtrarYPaginarRecetas(1)">
                            <option value="">Todas</option>
                            <option value="omnívora">Omnívora</option>
                            <option value="vegetariana">Vegetariana</option>
                            <option value="vegana">Vegana</option>
                            <option value="cetogenica">Cetogénica</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-secondary btn-block" onclick="limpiarFiltrosRecetario()">
                            <i class="fas fa-times mr-1"></i> Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 small text-muted">
            <span id="contadorRecetas">Mostrando recetas...</span>
            <span id="paginaActualLbl"></span>
        </div>

        <div class="row" id="gridRecetas"></div>

        <nav aria-label="Paginación de recetas" class="d-flex justify-content-center mt-2 mb-4">
            <ul class="pagination pagination-sm mb-0" id="paginacionRecetas"></ul>
        </nav>
    </div>

    <!-- Modal Detalle Completo de Receta (con Imagen + Ingredientes + Preparación paso a paso) -->
    <div class="modal fade" id="modalDetalleReceta" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="dr_titulo">Detalle de Receta</h5>
                        <small id="dr_sub" style="opacity:0.9;"></small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="dr_img_wrap" class="mb-3" style="display:none;">
                        <div class="position-relative text-center mb-2">
                            <img id="dr_img" src="" alt="Imagen de la receta" style="max-height:270px;width:100%;object-fit:cover;border-radius:12px;border:1px solid #e2e8f0;">
                            <span id="dr_img_badge" class="badge position-absolute" style="bottom:10px;left:12px;background:rgba(15,118,110,0.92);color:#fff;padding:6px 12px;border-radius:20px;font-size:12px;">Plato Preparado</span>
                        </div>
                        <div id="dr_thumbs" class="d-flex justify-content-center" style="gap:10px;"></div>
                    </div>
                    <div id="dr_macros" class="alert alert-success small mb-3"></div>
                    <div class="row">
                        <div class="col-md-5">
                            <h6 class="font-weight-bold text-success"><i class="fas fa-shopping-basket mr-1"></i>Ingredientes</h6>
                            <div id="dr_ing" style="white-space:pre-line;line-height:1.65;" class="small bg-light p-3 rounded mb-3"></div>
                        </div>
                        <div class="col-md-7">
                            <h6 class="font-weight-bold text-primary"><i class="fas fa-list-ol mr-1"></i>Preparación paso a paso</h6>
                            <div id="dr_prep" style="white-space:pre-line;line-height:1.7;" class="small bg-light p-3 rounded mb-3"></div>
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
const TODAS_RECETAS = <?= json_encode($recetas ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
const POR_PAGINA = 9;

function normTxt(s) {
    return (s || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

function renderCardReceta(r, idx) {
    const imgHtml = r.imagen_url
        ? `<img src="${r.imagen_url}" alt="${r.titulo}" loading="lazy" style="width:100%;height:180px;object-fit:cover;">`
        : `<div class="d-flex align-items-center justify-content-center" style="height:120px;background:linear-gradient(135deg,#ecfdf5 0%,#ccfbf1 100%);color:#0f766e;">
               <div class="text-center"><i class="fas fa-utensils fa-2x mb-1"></i><div class="small font-weight-bold">${r.categoria}</div></div>
           </div>`;
    const badgeFotos = (r.imagen_url && r.imagen_crudo_url)
        ? `<span class="badge position-absolute" style="bottom:10px;right:10px;background:rgba(15,23,42,0.78);color:#fff;padding:4px 9px;border-radius:16px;font-size:11px;"><i class="fas fa-images mr-1"></i>2 fotos (Preparado + Crudo)</span>`
        : '';
    return `<div class="col-lg-4 col-md-6 mb-4">
        <div class="card nutri-card h-100 d-flex flex-column" style="overflow:hidden;">
            <div class="position-relative" style="cursor:pointer;" onclick="verDetalleRecetaPorId(${r.id})">
                ${imgHtml}
                <span class="badge badge-success position-absolute" style="top:10px;left:10px;padding:5px 10px;">${r.categoria}</span>
                <span class="badge badge-info text-capitalize position-absolute" style="top:10px;right:10px;padding:5px 10px;">${r.tipo_dieta}</span>
                ${badgeFotos}
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="font-weight-bold text-dark mb-2" style="font-size:16px;">${r.titulo}</h5>
                <div class="small text-muted mb-3">
                    <i class="far fa-clock mr-1"></i>${r.tiempo_min} min &bull;
                    <span class="text-capitalize"><i class="fas fa-bullseye mr-1"></i>${r.objetivo}</span>
                </div>
                <div class="d-flex justify-content-between text-center rounded p-2 mb-3" style="background:#f0fdf4;border:1px solid #dcfce7;">
                    <div><div class="font-weight-bold text-success">${r.calorias}</div><small class="text-muted">kcal</small></div>
                    <div><div class="font-weight-bold text-dark">${r.proteinas}g</div><small class="text-muted">Prot</small></div>
                    <div><div class="font-weight-bold text-dark">${r.carbohidratos}g</div><small class="text-muted">Carb</small></div>
                    <div><div class="font-weight-bold text-dark">${r.grasas}g</div><small class="text-muted">Grasa</small></div>
                </div>
                <div class="mt-auto d-flex" style="gap:8px;">
                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="verDetalleRecetaPorId(${r.id})">
                        <i class="fas fa-eye mr-1"></i> Ver Receta
                    </button>
                    <button type="button" class="btn btn-success btn-sm flex-fill" onclick="agregarAlPlanPorId(${r.id})">
                        <i class="fas fa-calendar-plus mr-1"></i> Al Plan
                    </button>
                </div>
            </div>
        </div>
    </div>`;
}

function filtrarYPaginarRecetas(pagina = 1) {
    const q = normTxt(document.getElementById('q_ingrediente').value.trim());
    const cat = normTxt(document.getElementById('q_categoria').value);
    const dieta = normTxt(document.getElementById('q_dieta').value);

    const filtradas = TODAS_RECETAS.filter(r => {
        const matchQ = !q || normTxt(r.titulo).includes(q) || normTxt(r.ingredientes).includes(q) || normTxt(r.preparacion).includes(q);
        const matchCat = !cat || normTxt(r.categoria) === cat;
        const matchDieta = !dieta || normTxt(r.tipo_dieta) === dieta;
        return matchQ && matchCat && matchDieta;
    });

    const total = filtradas.length;
    const totalPags = Math.max(1, Math.ceil(total / POR_PAGINA));
    const pag = Math.min(Math.max(1, pagina), totalPags);
    const inicio = (pag - 1) * POR_PAGINA;
    const slice = filtradas.slice(inicio, inicio + POR_PAGINA);

    const grid = document.getElementById('gridRecetas');
    if (slice.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-warning">No encontramos recetas con esos filtros.</div></div>';
    } else {
        grid.innerHTML = slice.map((r, i) => renderCardReceta(r, i)).join('');
    }

    document.getElementById('contadorRecetas').textContent = `Mostrando ${slice.length} de ${total} recetas`;
    document.getElementById('paginaActualLbl').textContent = `Página ${pag} de ${totalPags}`;

    const pagUl = document.getElementById('paginacionRecetas');
    let htmlPag = '';
    if (totalPags > 1) {
        htmlPag += `<li class="page-item ${pag <= 1 ? 'disabled' : ''}"><a class="page-link" href="javascript:;" onclick="filtrarYPaginarRecetas(${pag - 1})">&laquo;</a></li>`;
        for (let p = 1; p <= totalPags; p++) {
            htmlPag += `<li class="page-item ${p === pag ? 'active' : ''}"><a class="page-link" href="javascript:;" onclick="filtrarYPaginarRecetas(${p})">${p}</a></li>`;
        }
        htmlPag += `<li class="page-item ${pag >= totalPags ? 'disabled' : ''}"><a class="page-link" href="javascript:;" onclick="filtrarYPaginarRecetas(${pag + 1})">&raquo;</a></li>`;
    }
    pagUl.innerHTML = htmlPag;
}

function limpiarFiltrosRecetario() {
    document.getElementById('q_ingrediente').value = '';
    document.getElementById('q_categoria').value = '';
    document.getElementById('q_dieta').value = '';
    filtrarYPaginarRecetas(1);
}

function cambiarFotoModalReceta(url, etiqueta) {
    document.getElementById('dr_img').src = url;
    document.getElementById('dr_img_badge').textContent = etiqueta;
}

function verDetalleRecetaPorId(id) {
    const r = TODAS_RECETAS.find(x => Number(x.id) === Number(id));
    if (!r) return;
    document.getElementById('dr_titulo').textContent = r.titulo;
    document.getElementById('dr_sub').textContent = `${r.categoria} • Dieta ${r.tipo_dieta} • ${r.tiempo_min} min • Objetivo: ${r.objetivo}`;
    const imgWrap = document.getElementById('dr_img_wrap');
    const thumbs = document.getElementById('dr_thumbs');
    const fotos = [];
    if (r.imagen_url) fotos.push({ url: r.imagen_url, lbl: 'Plato Preparado' });
    if (r.imagen_crudo_url) fotos.push({ url: r.imagen_crudo_url, lbl: 'Alimento Crudo / Ingredientes' });

    if (fotos.length > 0) {
        cambiarFotoModalReceta(fotos[0].url, fotos[0].lbl);
        thumbs.innerHTML = fotos.map((f, idx) => `
            <button type="button" class="btn btn-sm ${idx === 0 ? 'btn-success' : 'btn-outline-success'} d-flex align-items-center" style="gap:6px;"
                onclick="cambiarFotoModalReceta('${f.url.replace(/'/g, "\\'")}', '${f.lbl}')">
                <img src="${f.url}" style="width:32px;height:24px;object-fit:cover;border-radius:4px;">
                <span>${f.lbl}</span>
            </button>
        `).join('');
        imgWrap.style.display = 'block';
    } else {
        imgWrap.style.display = 'none';
    }
    document.getElementById('dr_macros').innerHTML = `<strong>${r.calorias} kcal</strong> &bull; Proteínas: ${r.proteinas}g &bull; Carbohidratos: ${r.carbohidratos}g &bull; Grasas: ${r.grasas}g &bull; Alérgenos: ${r.alergenos || 'Ninguno'}`;
    document.getElementById('dr_ing').textContent = r.ingredientes || '';
    document.getElementById('dr_prep').textContent = r.preparacion || '';
    document.getElementById('dr_btn_plan').onclick = function() {
        $('#modalDetalleReceta').modal('hide');
        agregarAlPlanPorId(r.id);
    };
    $('#modalDetalleReceta').modal('show');
}

function agregarAlPlanPorId(id) {
    const r = TODAS_RECETAS.find(x => Number(x.id) === Number(id));
    if (!r) return;
    const mapComida = { 'Desayuno': 'desayuno', 'Almuerzo': 'almuerzo', 'Cena': 'cena', 'Snack': 'desayuno' };
    const defaultComida = mapComida[r.categoria] || 'almuerzo';
    Swal.fire({
        title: 'Agregar al Planificador',
        html: `<div class="text-left">
            <p class="small text-muted mb-2"><strong>${r.titulo}</strong></p>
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
        fd.append('titulo', r.titulo);
        fetch('<?= base_url('planificador/agregar-receta'); ?>', { method: 'POST', body: fd })
            .then(x => x.json())
            .then(d => Swal.fire(d.ok ? '¡Agregada!' : 'Error', d.message, d.ok ? 'success' : 'error'));
    });
}

document.addEventListener('DOMContentLoaded', function() {
    filtrarYPaginarRecetas(1);
});
</script>
