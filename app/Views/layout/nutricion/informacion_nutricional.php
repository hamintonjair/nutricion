<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-apple-alt mr-2"></i>Tabla de Información Nutricional</h3>
                <p class="mb-0" style="opacity:0.9;">Consulta calorías, proteínas, carbohidratos, grasas y fibra por cada 100 g de <?= count($alimentos ?? []); ?> alimentos reales (haz clic en cualquier foto para ampliarla)</p>
            </div>
            <a href="<?= base_url('calculadora-nutricional'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-calculator mr-1"></i> Ir a la Calculadora
            </a>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-body py-3">
                <div class="row align-items-end">
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Buscar alimento</label>
                        <input type="text" id="filtroAlimentoNombre" class="form-control form-control-sm" placeholder="Ej: pollo, huevo, aguacate, lulo, trucha...">
                    </div>
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="small font-weight-bold">Categoría</label>
                        <select id="filtroAlimentoCat" class="form-control form-control-sm">
                            <option value="">Todas las categorías</option>
                            <option>Proteínas</option>
                            <option>Carbohidratos</option>
                            <option>Grasas Saludables</option>
                            <option>Legumbres</option>
                            <option>Lácteos</option>
                            <option>Frutas</option>
                            <option>Verduras</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="small font-weight-bold">Calorías máx. (por 100g)</label>
                        <input type="number" id="filtroAlimentoCal" class="form-control form-control-sm" placeholder="Ej: 200">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-block" onclick="limpiarFiltrosTablaAlimentos()">
                            <i class="fas fa-times mr-1"></i> Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle" id="tablaInfoAlimentos" style="width:100%;">
                        <thead class="thead-dark">
                            <tr>
                                <th>Alimento</th>
                                <th>Categoría</th>
                                <th class="text-right">Calorías (kcal)</th>
                                <th class="text-right">Proteínas (g)</th>
                                <th class="text-right">Carbs (g)</th>
                                <th class="text-right">Grasas (g)</th>
                                <th class="text-right">Fibra (g)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($alimentos ?? []) as $a): ?>
                                <tr>
                                    <td class="font-weight-bold">
                                        <div class="d-flex align-items-center" style="gap:10px;">
                                            <?php if (!empty($a['imagen_url'])): ?>
                                                <img src="<?= esc($a['imagen_url']); ?>" alt="<?= esc($a['nombre']); ?>" loading="lazy"
                                                    style="width:46px;height:38px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;flex-shrink:0;cursor:zoom-in;"
                                                    title="Haz clic para ampliar"
                                                    onclick='previsualizarAlimento(<?= json_encode([
                                                        "nombre" => (string) $a["nombre"],
                                                        "categoria" => (string) $a["categoria"],
                                                        "img" => (string) $a["imagen_url"],
                                                        "cal" => (float) $a["calorias"],
                                                        "prot" => (float) $a["proteinas"],
                                                        "carb" => (float) $a["carbohidratos"],
                                                        "gras" => (float) $a["grasas"],
                                                        "fib" => (float) $a["fibra"],
                                                    ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                            <?php endif; ?>
                                            <span><?= esc($a['nombre']); ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-info"><?= esc($a['categoria']); ?></span></td>
                                    <td class="text-right font-weight-bold text-success"><?= $a['calorias']; ?></td>
                                    <td class="text-right"><?= $a['proteinas']; ?></td>
                                    <td class="text-right"><?= $a['carbohidratos']; ?></td>
                                    <td class="text-right"><?= $a['grasas']; ?></td>
                                    <td class="text-right"><?= $a['fibra']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Previsualizar Alimento -->
    <div class="modal fade" id="modalPreviewAlimento" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="pa_nombre">Alimento</h5>
                        <small id="pa_cat" style="opacity:0.9;"></small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body text-center p-3">
                    <img id="pa_img" src="" alt="Alimento" style="max-width:100%;max-height:320px;object-fit:contain;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:14px;">
                    <div class="d-flex justify-content-between text-center rounded p-2" style="background:#f0fdf4;border:1px solid #dcfce7;">
                        <div><div class="font-weight-bold text-success" id="pa_cal">0</div><small class="text-muted">kcal</small></div>
                        <div><div class="font-weight-bold text-dark" id="pa_prot">0g</div><small class="text-muted">Prot</small></div>
                        <div><div class="font-weight-bold text-dark" id="pa_carb">0g</div><small class="text-muted">Carb</small></div>
                        <div><div class="font-weight-bold text-dark" id="pa_gras">0g</div><small class="text-muted">Grasa</small></div>
                        <div><div class="font-weight-bold text-dark" id="pa_fib">0g</div><small class="text-muted">Fibra</small></div>
                    </div>
                    <small class="text-muted d-block mt-2">Valores nutricionales de referencia por cada 100 g</small>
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
let dtInfoAlimentos = null;

function previsualizarAlimento(a) {
    document.getElementById('pa_nombre').textContent = a.nombre || '';
    document.getElementById('pa_cat').textContent = a.categoria || '';
    document.getElementById('pa_img').src = a.img || '';
    document.getElementById('pa_cal').textContent = a.cal;
    document.getElementById('pa_prot').textContent = a.prot + 'g';
    document.getElementById('pa_carb').textContent = a.carb + 'g';
    document.getElementById('pa_gras').textContent = a.gras + 'g';
    document.getElementById('pa_fib').textContent = a.fib + 'g';
    $('#modalPreviewAlimento').modal('show');
}

function limpiarFiltrosTablaAlimentos() {
    document.getElementById('filtroAlimentoNombre').value = '';
    document.getElementById('filtroAlimentoCat').value = '';
    document.getElementById('filtroAlimentoCal').value = '';
    if (dtInfoAlimentos) {
        dtInfoAlimentos.search('').columns().search('').draw();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    $.fn.dataTable.ext.search.push(function(settings, data) {
        if (settings.nTable.id !== 'tablaInfoAlimentos') return true;
        const maxCal = parseFloat(document.getElementById('filtroAlimentoCal').value);
        if (!isNaN(maxCal) && maxCal > 0) {
            const calRow = parseFloat(data[2]) || 0;
            if (calRow > maxCal) return false;
        }
        return true;
    });

    dtInfoAlimentos = $('#tablaInfoAlimentos').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, 'Todos']],
        order: [[0, 'asc']],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json' }
    });

    document.getElementById('filtroAlimentoNombre').addEventListener('input', function() {
        dtInfoAlimentos.column(0).search(this.value).draw();
    });
    document.getElementById('filtroAlimentoCat').addEventListener('change', function() {
        dtInfoAlimentos.column(1).search(this.value).draw();
    });
    document.getElementById('filtroAlimentoCal').addEventListener('input', function() {
        dtInfoAlimentos.draw();
    });
});
</script>
